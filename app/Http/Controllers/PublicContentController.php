<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\EventCategory;
use App\Models\Food;
use App\Models\Governorate;
use App\Models\Review;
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
        return view('home', [
            'events' => (clone $upcoming)->limit(8)->get(),
            // Keep the original seven-card coverflow: prioritize admin-selected events,
            // then fill remaining slots with active upcoming events.
            'trending' => (clone $upcoming)->reorder('is_trending', 'desc')
                ->orderBy('start_date')->orderBy('id')->limit(7)->get(),
        ]);
    }

    public function events(Request $request)
    {
        $q = Content::searchTerm($request->query('q'));
        $category = Content::searchTerm($request->query('category'));
        $governorate = Content::searchTerm($request->query('governorate'));
        $month = Content::searchTerm($request->query('month'));
        $sort = Content::searchTerm($request->query('sort', 'soonest'));
        $query = Content::searchName(Content::events(), $q);
        if ($category !== '') $query->whereHas('categories', fn (Builder $c) => $c->where('event_categories.is_active', true)->where('slug', $category));
        if ($governorate !== '') $query->whereHas('governorate', fn (Builder $g) => $g->where('slug', $governorate));
        if (preg_match('/^[0-9]{4}-(0[1-9]|1[0-2])$/', $month)) {
            [$year,$m] = explode('-', $month);
            $query->whereYear('start_date', $year)->whereMonth('start_date', $m);
        }
        if ($sort === 'latest') $query->orderByDesc('start_date');
        elseif ($sort === 'az') $query->orderBy('name->en');
        else $query->orderBy('start_date');
        $events = $query->orderBy('id')->paginate(12)->withQueryString();
        $categories = EventCategory::where('is_active', true)->orderBy('id')->get();
        $governorates = Governorate::where('is_active', true)->orderBy('id')->get();
        $eventDirectory = Content::events()->orderBy('start_date')->orderBy('id')->get();
        return view('public.pages.events', compact('events','categories','governorates','q','category','governorate','month','sort','eventDirectory'));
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
        return view('public.pages.events-details', compact('event','related','eventDirectory'));
    }

    public function guides(Request $request)
    {
        $q = Content::searchTerm($request->query('q'));
        $language = Content::searchTerm($request->query('language'));
        $governorate = Content::searchTerm($request->query('governorate'));
        $query = Content::guides();
        if ($q !== '') $query->where(fn (Builder $s) => $s->where('first_name','like','%'.$q.'%')->orWhere('last_name','like','%'.$q.'%')
            ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%'.$q.'%']));
        if ($language !== '') $query->whereJsonContains('languages', $language);
        if ($governorate !== '') $query->whereHas('places', fn (Builder $p) => $p->where('places.is_active', true)
            ->whereHas('governorate', fn (Builder $g) => $g->where('is_active',true)->where('slug',$governorate)));
        $guides = $query->orderBy('first_name')->orderBy('id')->paginate(12)->withQueryString();
        $languages = Content::guides()->reorder()->pluck('languages')->flatten()->filter(fn ($v) => is_string($v))->unique()->sort()->values();
        $governorates = Governorate::where('is_active',true)->orderBy('id')->get();
        return view('public.pages.plan-tour-guides', compact('guides','languages','governorates','q','language','governorate'));
    }

    public function guide(Request $request)
    {
        $id = $request->query('id');
        $guide = null;
        if ($id !== null) {
            abort_unless(is_string($id) && ctype_digit($id), 404);
            $guide = Content::guides()->findOrFail($id);
        }
        $reviews = $guide ? Review::where('is_active', true)->whereBetween('rating',[1,5])
            ->whereHas('booking', fn (Builder $q) => $q->where('status','completed')->where('booking_type','tour_guide')->where('tour_guide_id',$guide->id))
            ->latest()->paginate(10) : null;
        return view('public.pages.plan-tour-guides-details', compact('guide','reviews'));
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
        $foods = Content::searchName(Food::where('is_active',true),$q)->orderBy('id')->get();
        return view('public.pages.about-cuisine', compact('foods','q'));
    }

    public function traditions(Request $request)
    {
        $q = Content::searchTerm($request->query('q'));
        $traditions = Content::searchName(Tradition::where('is_active',true),$q)->orderBy('id')->paginate(12)->withQueryString();
        return view('public.pages.about-traditions', compact('traditions','q'));
    }

    public function gettingHere()
    {
        $companies = Content::approved(Company::query())->where('type','airline')->orderBy('id')->get();
        return view('public.pages.plan-getting-here', compact('companies'));
    }

    public function gettingAround()
    {
        $companies = Content::approved(Company::query())->where('type','transportation')->orderBy('id')->get();
        return view('public.pages.plan-getting-around', compact('companies'));
    }
}
