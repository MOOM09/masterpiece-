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

    public function websiteResources(OwnerWebsite $website): Collection
    {
        $resources = $this->resources($website->owner);

        return $website->establishment_key === null
            ? $resources
            : $resources->only([$website->establishment_key]);
    }

    public function workspaceKey(Owner $owner): ?string
    {
        $resources = $this->resources($owner);
        $selected = \App\Support\OwnerWorkspace::current($owner);
        if ($selected) {
            $key = $selected['type'].':'.$selected['id'];
            abort_unless($resources->has($key), 403);
            return $key;
        }
        abort_if($resources->count() > 1, 409, 'Select an establishment in your dashboard first.');
        return $resources->keys()->first();
    }

    public function workspaceSites(Owner $owner)
    {
        $key = $this->workspaceKey($owner);
        $query = OwnerWebsite::where('owner_id', $owner->id);
        if ($key === null) {
            return $query->whereRaw('1 = 0');
        }
        if ($this->resources($owner)->count() === 1) {
            return $query->where(fn ($q) => $q->where('establishment_key', $key)->orWhereNull('establishment_key'))
                ->orderByRaw('CASE WHEN establishment_key IS NULL THEN 1 ELSE 0 END');
        }
        return $query->where('establishment_key', $key);
    }

    public function syncSections(OwnerWebsite $website): Collection
    {
        $resources = $this->websiteResources($website);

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
