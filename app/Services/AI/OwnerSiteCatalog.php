<?php

namespace App\Services\AI;

use App\Models\Hotel;
use App\Models\Owner;
use App\Models\OwnerWebsite;
use App\Models\Restaurant;
use App\Support\PublicContent;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class OwnerSiteCatalog
{
    public function eligible(Owner $owner): bool
    {
        return $owner->approval_status === 'approved'
            && $owner->user()->where('role', 'owner')
                ->where('is_active', true)
                ->whereNotNull('email_verified_at')
                ->whereNotNull('phone_verified_at')
                ->exists();
    }

    public function resources(Owner $owner): Collection
    {
        if (! $this->eligible($owner)) {
            return collect();
        }

        $queries = [
            'hotel' => PublicContent::approved(Hotel::query())
                ->where('owner_id', $owner->id)->whereNull('external_provider')->whereNull('external_id'),
            'restaurant' => PublicContent::approved(Restaurant::query())
                ->where('owner_id', $owner->id)->whereNull('external_provider')->whereNull('external_id'),
        ];

        $resources = collect();

        foreach ($queries as $type => $query) {
            foreach ($query->orderBy('id')->get() as $item) {
                $name = $type === 'guide'
                    ? trim($item->first_name.' '.$item->last_name)
                    : PublicContent::text($item->name);

                $description = PublicContent::text(
                    $type === 'guide'
                        ? $item->bio
                        : $item->description
                );

                $resources->put($type.':'.$item->id, [
                    'type' => $type,
                    'id' => $item->id,
                    'name' => $name,
                    'description' => Str::limit(
                        strip_tags($description), 1200, ''
                    ),
                    'image' => PublicContent::image($item->images),
                    'url' => match ($type) {
                        'hotel' => route('public.catalog.hotels'),
                        'program' => route('programs.show', $item->id),
                        default => PublicContent::url($item->website_url ?? null),
                    },
                ]);
            }
        }

        return $resources;
    }

    public function syncSections(OwnerWebsite $website): Collection
    {
        $resources = $this->resources($website->owner);

        foreach ($resources as $resource) {
            $website->sections()->firstOrCreate([
                'resource_type' => $resource['type'],
                'resource_id' => $resource['id'],
            ], [
                'title' => Str::limit($resource['name'], 120, ''),
                'description' => $resource['description'],
            ]);
        }

        return $website->sections()->get()->filter(
            fn ($section) => $resources->has(
                $section->resource_type.':'.$section->resource_id
            )
        )->values();
    }
}
