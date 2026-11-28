<?php

namespace Tests\Feature;

use App\Models\Governorate;
use App\Models\Hotel;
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
        $governorate = Governorate::create(['name'=>['en'=>'Amman'], 'slug'=>'amman']);
        foreach ([
            ['Visible Hotel', 'approved', true],
            ['Hidden Hotel Pending', 'pending', true],
            ['Hidden Hotel Inactive', 'approved', false],
        ] as [$name, $status, $active]) {
            $hotel = new Hotel([
                'name'=>['en'=>$name],
                'governorate_id'=>$governorate->id,
                'is_active'=>$active,
            ]);
            $hotel->forceFill(['approval_status'=>$status])->save();
        }
        $this->get('/plan/hotels')->assertOk()
            ->assertSee('Visible Hotel')
            ->assertDontSee('Hidden Hotel Pending')
            ->assertDontSee('Hidden Hotel Inactive');
    }

    public function test_currency_service_does_not_expose_its_key(): void
    {
        config(['visit_jordan.currency_key'=>'example-test-key']);
        Cache::forget('vj.currency.v1.rates');
        Http::fake(['https://v6.exchangerate-api.com/*'=>Http::response([
            'result'=>'success', 'base_code'=>'JOD',
            'conversion_rates'=>['JOD'=>1,'USD'=>1.4],
            'private_value'=>'example-test-key',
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
        config(['visit_jordan.currency_key'=>null]);
        Http::fake();
        $this->getJson('/currency-rates/rates')->assertStatus(503);
        Http::assertNothingSent();
        $this->getJson('/currency-rates/unknown')->assertNotFound();
    }
}
