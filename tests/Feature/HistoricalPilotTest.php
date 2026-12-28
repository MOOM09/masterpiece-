<?php

namespace Tests\Feature;

use App\Models\Place;
use Database\Seeders\GovernorateSeeder;
use Database\Seeders\HistoricalPilotSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HistoricalPilotTest extends TestCase
{
    use RefreshDatabase;

    public function test_pilot_is_repeatable_and_preserves_admin_edits(): void
    {
        $this->seed([GovernorateSeeder::class, HistoricalPilotSeeder::class]);
        $petra = Place::where('slug', 'petra')->firstOrFail();
        $petra->update(['description' => ['en' => 'Admin edit']]);
        $this->seed(HistoricalPilotSeeder::class);
        $this->assertSame('Admin edit', $petra->fresh()->description['en']);
        $this->assertSame(2, Place::whereIn('slug', ['petra', 'roman-theatre'])->count());
        $this->get(route('public.catalog.historical'))->assertOk()->assertSee('Petra')->assertSee('Roman Theatre');
        $this->get(route('public.catalog-detail', ['kind' => 'place', 'id' => $petra->id]))->assertOk()->assertSee('Admin edit');
    }
}
