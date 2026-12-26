<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Favorite;
use App\Models\Review;
use App\Support\ProgramCatalog as Catalog;
use App\Support\PublicContent as Content;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ProgramPublicController extends Controller
{
    public function index(Request $r)
    {
        $d = $r->validate(['q' => 'nullable|string|max:100', 'city' => 'nullable|in:amman,maan,aqaba', 'type' => 'nullable|in:day,multi',
            'max_price' => 'nullable|numeric|min:0', 'date' => 'nullable|date_format:Y-m-d', 'sort' => 'nullable|in:price,price_desc,duration', 'page' => 'nullable|integer|min:1']);
        $q = Catalog::published()->with('company')->with(['departures' => fn ($q) => Catalog::upcoming($q)]);
        Content::searchName($q, Content::searchTerm($d['q'] ?? ''));
        if (! empty($d['city'])) {
            $q->whereJsonContains('destinations', $d['city']);
        }
        if (($d['type'] ?? '') === 'day') {
            $q->where('duration_days', 1);
        }
        if (($d['type'] ?? '') === 'multi') {
            $q->where('duration_days', '>', 1);
        }
        $items = $q->get()->map(function ($p) use ($d) {
            $deps = $p->departures->filter(fn ($dep) => $dep->remaining() > 0
                && (empty($d['date']) || $dep->starts_at->copy()->timezone('Asia/Amman')->toDateString() === $d['date'])
                && (! isset($d['max_price']) || (float) $dep->price_per_person <= (float) $d['max_price']));

            return ['program' => $p, 'next' => $deps->first(), 'price' => $deps->min('price_per_person')];
        })->filter(fn ($row) => $row['next'] !== null)->sort(function ($a, $b) use ($d) {
            return match ($d['sort'] ?? 'price') {
                'duration' => $a['program']->duration_days <=> $b['program']->duration_days,
                'price_desc' => (float) $b['price'] <=> (float) $a['price'],
                default => (float) $a['price'] <=> (float) $b['price'],
            };
        })->values();
        $page = min(max(1, (int) ($d['page'] ?? 1)), max(1, (int) ceil($items->count() / 5)));
        $items = new LengthAwarePaginator($items->forPage($page, 5)->values(), $items->count(), 5, $page, ['path' => $r->url(), 'query' => $r->except('page')]);

        return view('public.pages.programs', compact('items', 'd'));
    }

    public function show(Request $r, int $id)
    {
        $p = Catalog::published()->with(['company', 'activities' => fn ($q) => $q->orderBy('day_number')->orderBy('activity_order'), 'departures' => fn ($q) => Catalog::upcoming($q)])->findOrFail($id);
        $departures = $p->departures->map(fn ($dep) => ['departure' => $dep, 'remaining' => $dep->remaining()]);
        $favorite = $r->user()?->favorites()->where('target_type', 'tourism_program')->where('source', 'local')->where('target_id', (string) $p->id)->exists() ?? false;
        $reviews = Review::where('is_active', true)->whereHas('booking', fn ($q) => $q->where('tourism_program_id', $p->id)->where('status', 'completed'))->latest()->paginate(10);

        return view('public.pages.program-detail', compact('p', 'departures', 'favorite', 'reviews'));
    }

    public function favorite(Request $r, int $id)
    {
        $p = Catalog::published()->findOrFail($id);
        $keys = ['user_id' => $r->user()->id, 'target_type' => 'tourism_program', 'target_id' => (string) $id, 'source' => 'local'];
        if ($r->input('remove')) {
            Favorite::where($keys)->delete();
        } else {
            Favorite::firstOrCreate($keys, ['target_snapshot' => ['name' => Content::text($p->name)]]);
        }

        return back();
    }

    public function favorites(Request $r)
    {
        $ids = $r->user()->favorites()->where('target_type', 'tourism_program')->where('source', 'local')->pluck('target_id');
        $programs = Catalog::published()->whereIn('id', $ids)->paginate(10);

        return view('public.pages.program-favorites', compact('programs'));
    }

    public function review(Request $r, Booking $booking)
    {
        abort_unless($booking->user_id == $r->user()->id && $booking->booking_type === 'tourism_program' && $booking->status === 'completed', 404);
        $data = $r->validate(['rating' => 'required|integer|min:1|max:5', 'comment' => 'nullable|string|max:2000']);
        abort_if($booking->review()->exists(), 409, 'A review already exists.');
        Review::firstOrCreate(['booking_id' => $booking->id],$data + ['is_active' => true]);

        return back()->with('status','Review submitted.');
    }
}
