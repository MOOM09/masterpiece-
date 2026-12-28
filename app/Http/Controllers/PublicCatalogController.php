<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Hotel;
use App\Models\Restaurant;
use App\Models\Review;
use App\Models\TourismProgram;
use App\Support\PublicContent as Content;
use App\Support\SiteImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicCatalogController extends Controller
{
    public function index(Request $request, string $catalog): View
    {
        $settings = [
            'hotels' => ['Hotels', 'Find your next stay in Jordan.'],
            'companies' => ['Tourism Companies', 'Discover local travel specialists and tourism companies.'],
            'programs' => ['Tourism Programs', 'Explore programs offered by Jordanian tourism companies.'],
            'art' => [__('Art & Culture'), __('Explore Jordanian creativity, heritage and cultural experiences.')],
            'beaches' => [__('Beaches'), __('Discover coastal experiences and places by the water.')],
            'family' => [__('Family'), __('Find places to enjoy with the whole family.')],
            'restaurants' => [__('Restaurants'), __('Discover Jordanian hospitality and local dining.')],
            'historical' => [__('Historical Sites'), __('Step into the stories and heritage of Jordan.')],
            'shopping' => [__('Shopping'), __('Discover markets, shops and local crafts.')],
            'sports' => [__('Sports'), __('Explore active adventures and outdoor experiences.')],
        ];
        abort_unless(isset($settings[$catalog]), 404);
        [$title, $description] = $settings[$catalog];

        $query = match ($catalog) {
            'hotels' => Content::approved(Hotel::query())->with('governorate')
                ->whereHas('governorate', fn (Builder $q) => $q->where('is_active', true)),
            'restaurants' => Content::approved(Restaurant::query())->with('governorate')
                ->whereHas('governorate', fn (Builder $q) => $q->where('is_active', true)),
            'companies' => Content::approved(Company::query())->where('type', 'tourism'),
            'programs' => TourismProgram::query()->where('is_active', true)
                ->where('approval_status', 'approved')
                ->whereHas('company', fn (Builder $q) => Content::approved($q)->where('type', 'tourism')),
            default => $this->places($catalog),
        };

        $search = Content::searchTerm($request->query('q', ''));
        Content::searchName($query, $search);

        $items = $query->orderByDesc('id')->paginate(12)->withQueryString()
            ->through(fn ($item) => $this->card($item, $catalog));

        return view('public.catalog', compact('title', 'description', 'items', 'search'));
    }

    public function show(string $kind, string $id): View
    {
        if ($kind === 'program') {
            return app(ProgramPublicController::class)->show(request(), (int) $id);
        }
        $query = match ($kind) {
            'hotel' => Content::approved(Hotel::query())->with('governorate')->whereHas('governorate', fn (Builder $q) => $q->where('is_active', true)),
            'restaurant' => Content::approved(Restaurant::query())->with('governorate')->whereHas('governorate', fn (Builder $q) => $q->where('is_active', true)),
            'company' => Content::approved(Company::query()),
            'program' => TourismProgram::where('is_active', true)->where('approval_status', 'approved')
                ->whereHas('company', fn (Builder $q) => Content::approved($q)->where('type', 'tourism')),
            'place' => Content::places(),
            default => abort(404),
        };
        $item = $query->findOrFail($id);
        $activities = $kind === 'program' ? $item->activities()->orderBy('day_number')->orderBy('activity_order')->get() : collect();
        $reviews = in_array($kind, ['hotel', 'restaurant', 'program'], true)
            ? Review::where('is_active', true)->whereBetween('rating', [1, 5])
                ->whereHas('booking', function (Builder $q) use ($kind, $item) {
                    $column = $kind === 'program' ? 'tourism_program_id' : $kind.'_id';
                    $q->where('status', 'completed')->where('booking_type', $kind === 'program' ? 'tourism_program' : $kind)->where($column, $item->id);
                })->latest()->paginate(10) : null;
        $catalog = match ($kind) {
            'hotel' => 'hotels', 'restaurant' => 'restaurants','company' => 'companies','program' => 'programs',default => 'place',
        };
        $card = $this->card($item, $catalog);
        $historical = $kind === 'place' && $item->categories()->where('place_categories.slug', 'historical')->where('place_categories.is_active', true)->exists();
        $relatedGuides = $historical ? \App\Support\GuideCatalog::published()->whereHas('places', fn ($q) => $q->where('places.id', $item->id))->limit(6)->get() : collect();
        $relatedPrograms = $historical ? \App\Support\ProgramCatalog::published()->whereHas('activities', fn ($q) => $q->where('place_id', $item->id))->limit(6)->get() : collect();

        return view('public.catalog-detail', compact('item', 'card', 'kind', 'activities', 'reviews', 'historical', 'relatedGuides', 'relatedPrograms'));
    }

    private function places(string $catalog): Builder
    {
        $query = Content::places();

        if ($catalog === 'beaches') {
            return $query->where(function (Builder $q) {
                $q->whereHas('categories', fn (Builder $c) => $c->where('place_categories.is_active', true)
                    ->whereIn('slug', ['beach', 'beaches', 'coastal']))
                    ->orWhere('name->en', 'like', '%beach%')
                    ->orWhere('name->en', 'like', '%red sea%')
                    ->orWhere('name->en', 'like', '%marine%');
            });
        }
        $slugs = match ($catalog) {
            'art' => ['cultural', 'art'],
            'family' => ['entertainment', 'family'],
            'historical' => ['historical'],
            'shopping' => ['shopping'],
            'sports' => ['adventure', 'sports'],
            default => [],
        };

        return $query->whereHas('categories', fn (Builder $q) => $q
            ->where('place_categories.is_active', true)->whereIn('slug', $slugs));
    }

    private function translate(mixed $value): string
    {
        if (is_array($value)) {
            return (string) ($value[app()->getLocale()] ?? $value['en'] ?? '');
        }

        return is_string($value) ? $value : '';
    }

    private function imageUrl(mixed $images): string
    {
        foreach (is_array($images) ? $images : [] as $image) {
            if ($url = Content::url($image)) {
                return $url;
            }
            if (is_string($image)) {
                $path = ltrim($image, '/');
                if (str_starts_with($path, 'public/')) {
                    $path = substr($path, 7);
                }
                if (! str_contains($path, '..') && preg_match('~^(images|storage|visit-jordan)/[A-Za-z0-9_ ./%-]+$~', $path)) {
                    return SiteImage::url($path);
                }
            }
        }

        return SiteImage::url('images/petra.webp');
    }

    private function card($item, string $catalog): array
    {
        $detail = match ($catalog) {
            'hotels' => $item->stars ? $item->stars.'-star hotel' : 'Hotel',
            'restaurants' => $item->average_meal_price !== null ? 'Average meal: '.number_format((float) $item->average_meal_price, 3).' JOD' : $this->translate($item->cuisine_type),
            'programs' => $item->duration_days.' days · '.number_format((float) $item->price_per_person, 3).' JOD per person',
            'companies' => 'Tourism company',
            default => $item->entrance_fee !== null ? 'Entry: '.number_format((float) $item->entrance_fee, 3).' JOD' : '',
        };

        return [
            'name' => $this->translate($item->name),
            'details_url' => route('public.catalog-detail', ['kind' => match ($catalog) {
                'hotels' => 'hotel','restaurants' => 'restaurant','companies' => 'company','programs' => 'program',default => 'place'
            }, 'id' => $item->id]),
            'description' => Str::limit($this->translate($item->description), 220),
            'location' => $item->relationLoaded('governorate') ? $this->translate($item->governorate?->name) : '',
            'image' => $this->imageUrl($item->images),
            'detail' => $detail,
            'url' => Content::url($item->website_url ?? null) ?? Content::url($item->google_maps_url ?? null),
        ];
    }
}
