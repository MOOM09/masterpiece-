<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Governorate;
use App\Models\Hotel;
use App\Models\Place;
use App\Models\User;
use Database\Seeders\GovernorateCarouselSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_are_accessible(): void
    {
        foreach ([
            '/', '/about', '/about/geography', '/about/history', '/about/governorates',
            '/about/traditions', '/about/cuisine', '/plan/getting-here', '/plan/getting-around',
            '/plan/hotels', '/plan/tour-guides', '/plan/tour-guides/details', '/plan/tourism-companies',
            '/plan/tourism-programs', '/things-to-do', '/things-to-do/art-culture', '/things-to-do/beaches',
            '/things-to-do/family', '/things-to-do/restaurants', '/things-to-do/historical-sites',
            '/things-to-do/shopping', '/things-to-do/sports', '/events', '/events/details',
            '/currency-converter', '/login', '/register',
        ] as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_hotel_catalog_only_exposes_active_approved_records(): void
    {
        $governorate = Governorate::create(['name' => ['en' => 'Amman'], 'slug' => 'amman']);
        foreach ([
            ['Visible Hotel', 'approved', true],
            ['Hidden Hotel Pending', 'pending', true],
            ['Hidden Hotel Inactive', 'approved', false],
        ] as [$name, $status, $active]) {
            $hotel = new Hotel([
                'name' => ['en' => $name],
                'governorate_id' => $governorate->id,
                'is_active' => $active,
            ]);
            $hotel->forceFill(['approval_status' => $status])->save();
            $hotel->rooms()->create(['name'=>'Double','max_adults'=>2,'stock'=>2,'nightly_price'=>55,'currency'=>'JOD','board'=>'ROOM ONLY','is_active'=>true]);
        }
        $this->get('/plan/hotels')->assertOk()->assertDontSee('Visible Hotel');
        $this->get('/plan/hotels?'.http_build_query(['city'=>'amman','source'=>'local','check_in'=>today()->addDay()->toDateString(),'check_out'=>today()->addDays(3)->toDateString(),'adults'=>2]))->assertOk()
            ->assertSee('Visible Hotel')
            ->assertDontSee('Hidden Hotel Pending')
            ->assertDontSee('Hidden Hotel Inactive');
    }

    public function test_currency_service_does_not_expose_its_key(): void
    {
        config(['visit_jordan.currency_key' => 'example-test-key']);
        Cache::forget('vj.currency.v1.rates');
        Http::fake(['https://v6.exchangerate-api.com/*' => Http::response([
            'result' => 'success', 'base_code' => 'JOD',
            'conversion_rates' => ['JOD' => 1, 'USD' => 1.4],
            'private_value' => 'example-test-key',
        ])]);

        $this->getJson('/currency-rates/rates')->assertOk()
            ->assertJsonPath('conversion_rates.JOD', 1)
            ->assertDontSee('example-test-key');
        Http::assertSentCount(1);
        $this->getJson('/currency-rates/rates')->assertOk();
        Http::assertSentCount(1);
    }

    public function test_currency_service_is_unavailable_without_a_key(): void
    {
        config(['visit_jordan.currency_key' => null]);
        Http::fake();
        $this->getJson('/currency-rates/rates')->assertStatus(503);
        Http::assertNothingSent();
        $this->getJson('/currency-rates/unknown')->assertNotFound();
    }

    public function test_food_crud_is_reflected_on_public_cuisine_page(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);
        $response = $this->postJson('/api/admin/foods', [
            'name' => ['en' => 'Integration dish'],
            'description' => ['en' => 'First version'],
            'is_active' => true,
        ])->assertCreated();
        $id = $response->json('data.id');
        $this->get('/about/cuisine')->assertOk()->assertSee('Integration dish')->assertSee('First version');
        $this->putJson('/api/admin/foods/'.$id, [
            'name' => ['en' => 'Updated integration dish'],
            'description' => ['en' => 'Second version'],
            'is_active' => true,
        ])->assertOk();
        $this->get('/about/cuisine')->assertSee('Updated integration dish')->assertSee('Second version')->assertDontSee('First version');
        $this->deleteJson('/api/admin/foods/'.$id)->assertSuccessful();
        $this->get('/about/cuisine')->assertDontSee('Updated integration dish');
    }

    public function test_event_changes_are_reflected_on_home_and_details(): void
    {
        $gov = Governorate::create(['name' => ['en' => 'Amman'], 'slug' => 'amman', 'is_active' => true]);
        $event = Event::create([
            'name' => ['en' => 'Integration festival'], 'slug' => 'integration-festival',
            'description' => ['en' => 'Festival description'], 'governorate_id' => $gov->id,
            'start_date' => today()->addDays(10), 'is_trending' => true, 'is_active' => true,
        ]);
        $this->get('/')->assertSee('Integration festival');
        $this->get('/events')->assertSee('Integration festival');
        $this->get('/events/details?id='.$event->id)->assertSee('Festival description');
        $event->update(['is_active' => false]);
        $this->get('/')->assertDontSee('Integration festival');
        $this->get('/events')->assertDontSee('Integration festival');
        $this->get('/events/details?id='.$event->id)->assertNotFound();
    }

    public function test_home_coverflow_prioritizes_featured_events_and_fills_five_slots(): void
    {
        $gov = Governorate::create(['name' => ['en' => 'Amman'], 'slug' => 'amman', 'is_active' => true]);
        $ids = [];
        for ($i = 1; $i <= 9; $i++) {
            $ids[$i] = Event::create([
                'name' => ['en' => 'Coverflow event '.$i], 'slug' => 'coverflow-'.$i,
                'governorate_id' => $gov->id, 'start_date' => today()->addDays($i),
                'is_active' => true, 'is_trending' => $i >= 6,
            ])->id;
        }
        Event::create([
            'name' => ['en' => 'Hidden coverflow event'], 'slug' => 'hidden-coverflow',
            'governorate_id' => $gov->id, 'start_date' => today()->addDay(),
            'is_active' => false, 'is_trending' => true,
        ]);
        Event::create([
            'name' => ['en' => 'Past coverflow event'], 'slug' => 'past-coverflow',
            'governorate_id' => $gov->id, 'start_date' => today()->subDays(2),
            'end_date' => today()->subDay(), 'is_active' => true, 'is_trending' => true,
        ]);

        $this->get('/')->assertOk()->assertViewHas('trending', fn ($events) => $events->pluck('id')->all() === [$ids[6], $ids[7], $ids[8], $ids[9], $ids[1]]
        )->assertViewHas('events', fn ($events) => $events->pluck('id')->all() === [$ids[2], $ids[3], $ids[4], $ids[5]]);
    }

    public function test_governorate_carousel_uses_original_content_without_overwriting_edits(): void
    {
        $gov = Governorate::create([
            'name' => ['en' => 'Irbid'], 'slug' => 'irbid', 'is_active' => true,
            'description' => ['en' => 'Existing province description'],
        ]);
        $this->seed(GovernorateCarouselSeeder::class);
        $gov->refresh();
        $this->assertSame('Existing province description', $gov->description['en']);
        $this->assertSame('Northern Jordan', $gov->carousel_region['en']);
        $this->get('/about/governorates')->assertOk()
            ->assertSee('Dar As-Saraya Museum')
            ->assertSee('irbidMuseum.png');
        $gov->update(['carousel_summary' => ['en' => 'Edited carousel summary']]);
        $this->seed(GovernorateCarouselSeeder::class);
        $this->get('/about/governorates')->assertSee('Edited carousel summary');
        $gov->update(['is_active' => false]);
        $this->get('/about/governorates')->assertDontSee('Edited carousel summary');
    }

    public function test_inactive_governorates_and_places_are_not_public(): void
    {
        $gov = Governorate::create(['name' => ['en' => 'Integration district'], 'slug' => 'integration', 'is_active' => true]);
        $place = Place::create(['name' => ['en' => 'Integration place'], 'slug' => 'integration-place', 'governorate_id' => $gov->id, 'is_active' => true]);
        $this->get('/about/governorates')->assertSee('Integration place');
        $this->get('/discover/place/'.$place->id)->assertOk();
        $gov->update(['is_active' => false]);
        $this->get('/about/governorates')->assertDontSee('Integration district')->assertDontSee('Integration place');
        $this->get('/discover/place/'.$place->id)->assertNotFound();
    }
}
