<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\SiteImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteImageConsolidationTest extends TestCase
{
    use RefreshDatabase;

    private const FIRST_KEY = 'visit-jordan/pages/plan/planImage/guides/aqba.png';

    private const SECOND_KEY = 'visit-jordan/pages/plan/planImage/gettingHere/aqba.png';

    private const SHARED_PATH = 'images/aqba.png';

    public function test_migration_preserves_all_keys_and_resolves_shared_files(): void
    {
        $images = DB::table('site_images')->pluck('path', 'key');
        $changed = $images->filter(fn ($path, $key) => $path !== $key);

        $this->assertCount(63, $changed);
        $this->assertCount(11, $changed->unique());
        $this->assertSame(self::SHARED_PATH, $images[self::FIRST_KEY]);
        $this->assertSame(self::SHARED_PATH, $images[self::SECOND_KEY]);

        foreach ($changed as $path) {
            $this->assertFileExists(public_path($path));
        }

        config(['site-images.cdn_url' => null]);
        $this->assertSame(asset(self::SHARED_PATH), SiteImage::url(self::FIRST_KEY));
        $this->assertSame(asset(self::SHARED_PATH), SiteImage::url(self::SECOND_KEY));
    }

    public function test_migration_preserves_custom_images_when_reapplied(): void
    {
        $customPath = 'storage/site-images/custom.png';
        DB::table('site_images')->where('key', self::FIRST_KEY)->update(['path' => $customPath]);
        $before = DB::table('site_images')->orderBy('id')->pluck('path', 'key')->all();

        $migration = require database_path('migrations/2026_12_26_140000_consolidate_duplicate_site_image_paths.php');
        $migration->down();

        $this->assertDatabaseHas('site_images', ['key' => self::FIRST_KEY, 'path' => $customPath]);
        $this->assertDatabaseHas('site_images', ['key' => self::SECOND_KEY, 'path' => self::SECOND_KEY]);

        $migration->up();

        $this->assertSame($before, DB::table('site_images')->orderBy('id')->pluck('path', 'key')->all());
    }

    public function test_admin_can_replace_one_image_without_changing_another(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $id = DB::table('site_images')->where('key', self::FIRST_KEY)->value('id');

        $this->actingAs($admin)->post(route('admin.site-images.update', $id), [
            'image' => UploadedFile::fake()->image('replacement.png'),
        ])->assertRedirect(route('admin.site-images.index'));

        $path = DB::table('site_images')->where('id', $id)->value('path');

        $this->assertStringStartsWith('storage/site-images/', $path);
        Storage::disk('public')->assertExists(substr($path, strlen('storage/')));
        $this->assertDatabaseHas('site_images', ['key' => self::SECOND_KEY, 'path' => self::SHARED_PATH]);
    }
}
