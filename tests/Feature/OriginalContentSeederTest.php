<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Event;
use App\Models\Food;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GovernorateSeeder;
use Database\Seeders\OriginalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OriginalContentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_skips_undated_event_and_preserves_existing_records(): void
    {
        $this->seed([GovernorateSeeder::class, CategorySeeder::class, OriginalContentSeeder::class]);

        $this->assertDatabaseMissing('events', ['slug' => 'wadi-rum-desert-runners']);
        $this->assertDatabaseHas('events', ['slug' => 'mds-120-jordan', 'is_active' => false]);
        $this->assertGreaterThan(0, Food::count());
        $this->assertGreaterThan(0, Company::count());

        $food = Food::where('name->en', 'Mansaf')->firstOrFail();
        $food->update(['description' => ['en' => 'Edited by admin']]);
        $counts = [Event::count(), Food::count(), Company::count()];

        $this->seed(OriginalContentSeeder::class);

        $this->assertSame($counts, [Event::count(), Food::count(), Company::count()]);
        $this->assertSame('Edited by admin', $food->fresh()->description['en']);
    }
}
