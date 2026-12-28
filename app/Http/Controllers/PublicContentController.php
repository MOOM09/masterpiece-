<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\EventCategory;
use App\Models\Food;
use App\Models\Governorate;
use App\Models\Hotel;
use App\Models\Restaurant;
use App\Support\GuideCatalog;
use App\Models\Tradition;
use App\Support\PublicContent as Content;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PublicContentController extends Controller
{
    public function home()
    {
        $upcoming = Content::events()->where(function (Builder $q) {
            $q->whereDate('start_date', '>=', today())
                ->orWhereDate('end_date', '>=', today());
        })->orderBy('start_date');
        $relations = $upcoming->getEagerLoads();
        $upcoming->withoutEagerLoads();

        // Prioritize admin-selected events in the five-card coverflow.
        $trending = (clone $upcoming)->reorder('is_trending', 'desc')
            ->orderBy('start_date')->orderBy('id')->limit(5)->get();

        // Do not duplicate any of the five coverflow events.
        $events = (clone $upcoming)->whereNotIn('id', $trending->modelKeys())->orderBy('id')->limit(4)->get();
        if ($events->count() < 4) {
            $archive = Content::events()->withoutEagerLoads()
                ->whereNotIn('id', $trending->modelKeys())->whereNotIn('id', $events->modelKeys())
                ->whereDate('start_date', '<', today())
                ->where(fn (Builder $q) => $q->whereNull('end_date')->orWhereDate('end_date', '<', today()))
                ->orderByDesc('start_date')->orderBy('id')->limit(4 - $events->count())->get();
            $events = $events->concat($archive);
        }

        // Load shared relations once for both homepage sections.
        $events->concat($trending)->load($relations);

        $airlines = Content::approved(Company::query())->where('type', 'airline')->orderBy('id')->limit(4)->get();
        $bookableHotels = Content::approved(Hotel::query())
            ->whereHas('governorate', fn (Builder $q) => $q->where('is_active', true)->whereIn('slug', ['amman', 'aqaba', 'maan']))
            ->whereHas('rooms', fn (Builder $q) => $q->where('is_active', true)->where('stock', '>', 0))
            ->with('governorate')->orderBy('id')->limit(3)->get();

        $bookableRestaurants = Content::approved(Restaurant::query())
            ->whereNotNull('owner_id')->whereNull('external_provider')->whereNull('external_id')
            ->where('reservation_price', '>', 0)->where('reservation_capacity', '>', 0)
            ->where(fn ($q) => $q->whereJsonLength('reservation_slots', '>', 0)->orWhereNotNull('reservation_opens_at'))
            ->whereHas('governorate', fn (Builder $q) => $q->where('is_active', true))
            ->orderBy('id')->limit(3)->get();
        $bookableGuides = GuideCatalog::published()->withoutEagerLoads()->orderBy('id')->limit(3)->get();

        return view('home', compact('events', 'trending', 'airlines', 'bookableHotels', 'bookableRestaurants', 'bookableGuides'));
    }

    public function events(Request $request)
    {
        $q = Content::searchTerm($request->query('q'));
        $category = Content::searchTerm($request->query('category'));
        $governorate = Content::searchTerm($request->query('governorate'));
        $month = Content::searchTerm($request->query('month'));
        $sort = Content::searchTerm($request->query('sort', 'soonest'));
        $query = Content::searchName(Content::events(), $q);
        if ($category !== '') {
            $query->whereHas('categories', fn (Builder $c) => $c->where('event_categories.is_active', true)->where('slug', $category));
        }
        if ($governorate !== '') {
            $query->whereHas('governorate', fn (Builder $g) => $g->where('slug', $governorate));
        }
        if (preg_match('/^[0-9]{4}-(0[1-9]|1[0-2])$/', $month)) {
            [$year,$m] = explode('-', $month);
            $query->whereYear('start_date', $year)->whereMonth('start_date', $m);
        }
        if ($sort === 'latest') {
            $query->orderByDesc('start_date');
        } elseif ($sort === 'az') {
            $query->orderBy('name->en');
        } else {
            $query->orderBy('start_date');
        }
        $events = $query->orderBy('id')->paginate(12)->withQueryString();
        $categories = EventCategory::where('is_active', true)->orderBy('id')->get();
        $governorates = Governorate::where('is_active', true)->orderBy('id')->get();
        $eventDirectory = Content::events()->orderBy('start_date')->orderBy('id')->get();

        return view('public.pages.events', compact('events', 'categories', 'governorates', 'q', 'category', 'governorate', 'month', 'sort', 'eventDirectory'));
    }

    public function event(Request $request)
    {
        $id = $request->query('id');
        $event = null;
        if ($id !== null) {
            abort_unless(is_string($id) && ctype_digit($id), 404);
            $event = Content::events()->findOrFail($id);
        }
        $related = $event ? Content::events()->where('id', '!=', $event->id)->orderBy('start_date')->limit(3)->get() : collect();
        $eventDirectory = $event ? collect([$event])->concat($related) : collect();

        return view('public.pages.events-details', compact('event', 'related', 'eventDirectory'));
    }

    public function governorates()
    {
        $governorates = Governorate::where('is_active', true)->orderBy('id')
            ->with(['places' => fn ($q) => $q->where('places.is_active', true)->orderBy('id')])->get();

        return view('public.pages.about-governorates', compact('governorates'));
    }

    public function cuisine(Request $request)
    {
        $q = Content::searchTerm($request->query('q'));
        $foods = Content::searchName(Food::where('is_active', true), $q)->orderBy('id')->get();

        return view('public.pages.about-cuisine', compact('foods', 'q'));
    }

    public function traditions(Request $request)
    {
        $traditions = Tradition::where('is_active', true)->orderBy('id')->paginate(12);

        return view('public.pages.about-traditions', compact('traditions'));
    }

    public function gettingHere()
    {
        return view('public.pages.plan-getting-here');
    }

    public function gettingAround()
    {
        $companies = Content::approved(Company::query())->where('type', 'transportation')->orderBy('id')->get();

        return view('public.pages.plan-getting-around', compact('companies'));
    }
}
