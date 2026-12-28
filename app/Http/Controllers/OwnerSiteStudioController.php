<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use App\Models\OwnerWebsite;
use App\Services\AI\OwnerSiteCatalog;
use App\Services\AI\OwnerSiteGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OwnerSiteStudioController extends Controller
{
    public function __construct(
        private readonly OwnerSiteCatalog $catalog,
    ) {}

    private function owner(Request $request): Owner
    {
        $owner = Owner::query()
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        abort_unless($this->catalog->eligible($owner) && $owner->portalCapabilities()['studio'], 403);

        return $owner;
    }

    private function mine(Request $request): OwnerWebsite
    {
        return $this->catalog->workspaceSites($this->owner($request))->firstOrFail();
    }

    public function index(Request $request)
    {
        $owner = $this->owner($request);

        $key = $this->catalog->workspaceKey($owner);
        $website = $this->catalog->workspaceSites($owner)->first();
        $resources = $this->catalog->resources($owner)->only($key ? [$key] : []);

        return view('site-studio.index', [
            'owner' => $owner,
            'website' => $website,
            'sections' => $website
                ? $this->catalog->syncSections($website)
                : collect(),
            'resources' => $resources,
            'establishmentKey' => $key,
        ]);
    }

    private function settings(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:120',
            'tagline' => 'nullable|string|max:180',
            'intro' => 'nullable|string|max:1600',
            'template' => ['sometimes', 'required', Rule::in(array_keys(config('site_studio.templates')))],
            'theme' => [
                'required',
                Rule::in(config('site_studio.themes')),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $owner = $this->owner($request);
        $data = $this->settings($request);

        $key = $this->catalog->workspaceKey($owner);
        abort_if($key === null, 422);

        DB::transaction(function () use ($owner, $data, $key) {
            Owner::query()->whereKey($owner->id)
                ->lockForUpdate()->firstOrFail();

            abort_if(
                $this->catalog->workspaceSites($owner)->exists(),
                409
            );

            $slug = Str::limit(Str::slug($data['name']), 60, '');

            $website = OwnerWebsite::create($data + [
                'owner_id' => $owner->id,
                'establishment_key' => $key,
                'slug' => ($slug ?: 'site').'-'.Str::lower(Str::random(12)),
            ]);

            $this->catalog->syncSections($website);
        });

        return back()->with('success', 'Website created.');
    }

    public function update(Request $request)
    {
        $website = $this->mine($request);
        $data = $this->settings($request);

        $request->validate([
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'hero' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:6144',
            'maps_url' => 'nullable|url|max:2048',
            'confirm_maps' => 'nullable|accepted',
        ]);

        $maps = $request->input('maps_url');

        if ($maps) {
            $host = strtolower((string) parse_url($maps, PHP_URL_HOST));

            abort_unless(
                parse_url($maps, PHP_URL_SCHEME) === 'https'
                && in_array($host, [
                    'google.com',
                    'www.google.com',
                    'maps.google.com',
                    'maps.app.goo.gl',
                ], true)
                && $request->boolean('confirm_maps'),
                422
            );
        }

        $data['maps_url'] = $maps;

        $oldPaths = [];
        $newPaths = [];

        try {
            foreach (['logo' => 'logo_path', 'hero' => 'hero_image_path'] as $input => $field) {
                if ($request->hasFile($input)) {
                    $path = $request->file($input)->store(
                        'owner-sites/'.$website->id,
                        'public'
                    );

                    if (! $path) {
                        throw new \RuntimeException('Upload failed.');
                    }

                    $newPaths[] = $path;
                    $oldPaths[] = $website->{$field};
                    $data[$field] = $path;
                }
            }

            $website->update($data);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($newPaths);

            throw $exception;
        }

        foreach ($oldPaths as $path) {
            if (is_string($path)
                && str_starts_with($path, 'owner-sites/'.$website->id.'/')) {
                Storage::disk('public')->delete($path);
            }
        }

        return back()->with('success', 'Website updated.');
    }

    public function section(Request $request, int $section)
    {
        $website = $this->mine($request);

        $item = $this->catalog->syncSections($website)
            ->firstWhere('id', $section);

        abort_unless($item, 404);

        $data = $request->validate([
            'title' => 'required|string|max:120',
            'description' => 'nullable|string|max:1600',
            'sort_order' => 'required|integer|min:0|max:9999',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        unset($data['images']);

        $files = $request->file('images', []);
        $uploaded = [];

        try {
            DB::transaction(function () use ($item, $website, $data, $files, &$uploaded) {
                $locked = $website->sections()
                    ->whereKey($item->id)->lockForUpdate()->firstOrFail();

                $images = $locked->images ?? [];

                abort_if(
                    count($images) + count($files)
                        > config('site_studio.max_section_images'),
                    422
                );

                foreach ($files as $file) {
                    $path = $file->store(
                        'owner-sites/'.$website->id.'/sections',
                        'public'
                    );

                    if (! $path) {
                        throw new \RuntimeException('Upload failed.');
                    }

                    $uploaded[] = $path;
                    $images[] = $path;
                }

                $locked->update($data + ['images' => $images]);
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($uploaded);

            throw $exception;
        }

        return back()->with('success', 'Section updated.');
    }

    public function deleteImage(Request $request, int $section, int $index)
    {
        $website = $this->mine($request);

        $item = $this->catalog->syncSections($website)
            ->firstWhere('id', $section);

        abort_unless($item, 404);

        $path = DB::transaction(function () use ($website, $item, $index) {
            $locked = $website->sections()
                ->whereKey($item->id)->lockForUpdate()->firstOrFail();

            $images = $locked->images ?? [];

            abort_unless(isset($images[$index]), 404);

            $path = $images[$index];

            unset($images[$index]);

            $locked->update(['images' => array_values($images)]);

            return $path;
        });

        if (is_string($path)
            && str_starts_with($path, 'owner-sites/'.$website->id.'/')) {
            Storage::disk('public')->delete($path);
        }

        return back()->with('success', 'Image removed.');
    }

    public function generate(Request $request, OwnerSiteGenerator $generator)
    {
        $website = $this->mine($request);

        $data = $request->validate([
            'prompt' => 'nullable|string|max:2000|required_if:mode,edit',
            'mode' => 'nullable|in:generate,edit,undo',
            'website_id' => 'nullable|integer',
        ]);
        $mode = $data['mode'] ?? 'generate';
        abort_if(isset($data['website_id']) && (int) $data['website_id'] !== $website->id, 409);
        $key = 'studio_ai_undo.'.$website->id;
        $fields = ['tagline', 'intro', 'design', 'ai_generated_at'];
        $sectionFields = ['title', 'description', 'sort_order'];
        $snapshot = fn ($site) => [
            'website' => $site->only($fields),
            'sections' => $site->sections()->get()->mapWithKeys(fn ($s) => [$s->id => $s->only($sectionFields)])->all(),
        ];

        if ($mode === 'undo') {
            $previous = $request->session()->get($key);
            if (! is_array($previous)) {
                return back();
            }
            DB::transaction(function () use ($website, $previous, $snapshot) {
                $locked = OwnerWebsite::query()->whereKey($website->id)->lockForUpdate()->firstOrFail();
                abort_unless($snapshot($locked) == $previous['after'], 409);
                $locked->forceFill($previous['before']['website'])->save();
                foreach ($previous['before']['sections'] as $id => $values) {
                    $locked->sections()->whereKey($id)->update($values);
                }
            });
            $request->session()->forget($key);
            return back()->with('success', app()->getLocale() === 'ar' ? 'تم التراجع عن آخر تعديل.' : 'Last AI change undone.');
        }

        $before = $snapshot($website);
        try {
            $generator->generate($website, $data['prompt'] ?? '', $mode === 'edit');
        } catch (\RuntimeException|\JsonException $exception) {
            return back()->withErrors([
                'ai' => 'AI is temporarily unavailable. Please try again later.',
            ]);
        }
        $request->session()->put($key, ['before' => $before, 'after' => $snapshot($website->fresh())]);

        return back()->with('success', 'AI content generated.');
    }

    public function preview(Request $request)
    {
        return $this->renderSite($this->mine($request));
    }

    public function publish(Request $request)
    {
        $website = $this->mine($request);

        abort_if($this->catalog->websiteResources($website)->isEmpty(), 422);

        DB::transaction(function () use ($website) {
            $locked = OwnerWebsite::query()
                ->whereKey($website->id)->lockForUpdate()->firstOrFail();

            abort_unless($locked->is_active, 403);

            if (! $locked->trial_started_at) {
                $locked->trial_started_at = now();
                $locked->trial_ends_at = now()->addMonthsNoOverflow(
                    config('site_studio.trial_months')
                );
            }

            abort_unless($locked->hasValidSubscription(), 403);

            $locked->is_published = true;
            $locked->save();
        });

        return back()->with('success', 'Website published.');
    }

    public function unpublish(Request $request)
    {
        $website = $this->mine($request);
        $website->is_published = false;
        $website->save();

        return back()->with('success', 'Website unpublished.');
    }

    public function show(string $slug)
    {
        $website = OwnerWebsite::query()
            ->where('slug', $slug)->firstOrFail();

        abort_unless(
            $website->hasAccess()
                && $this->catalog->eligible($website->owner),
            404
        );

        abort_if($this->catalog->websiteResources($website)->isEmpty(), 404);

        return $this->renderSite($website);
    }

    private function renderSite(OwnerWebsite $website)
    {
        $resources = $this->catalog->websiteResources($website);

        $sections = $website->sections()->get()->filter(
            fn ($section) => $resources->has(
                $section->resource_type.':'.$section->resource_id
            )
        );

        return response()->view('site-studio.public', [
            'website' => $website,
            'resources' => $resources,
            'sections' => $sections,
        ])->withHeaders([
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; style-src 'self' 'unsafe-inline'; "
                ."img-src 'self' https: data:; font-src 'self'; "
                ."base-uri 'none'; form-action 'self'; frame-ancestors 'self'",
        ]);
    }
}
