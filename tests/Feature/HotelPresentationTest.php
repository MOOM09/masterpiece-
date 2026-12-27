<?php

namespace Tests\Feature;

use App\Support\HotelPresentation;
use App\Support\TranslationFields;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HotelPresentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_common_hotel_labels_and_dates_use_selected_language(): void
    {
        app()->setLocale('ar');
        $this->assertSame('غرفة مزدوجة عادية', HotelPresentation::localized('Double Standard'));
        $this->assertSame(__('Bed and breakfast'), HotelPresentation::localized('BED AND BREAKFAST'));
        $this->assertStringNotContainsString('Dec', HotelPresentation::date('2026-12-28'));
        $this->assertStringNotContainsString('T23:', HotelPresentation::date('2026-12-26T23:59:00+03:00', true));
        app()->setLocale('fr');
        $this->assertSame('Chambre standard à lits jumeaux', HotelPresentation::localized('Standard Twin'));
        $this->assertStringContainsString('décembre', HotelPresentation::date('2026-12-28'));
        $this->assertDatabaseCount('hotel_translation_requests', 0);
    }

    public function test_supplier_text_is_queued_once_and_cached_translation_used_without_http(): void
    {
        Http::fake();
        app()->setLocale('ar');
        $source = 'A unique description from the hotel supplier.';
        $this->assertNull(HotelPresentation::localized($source, false));
        $this->assertDatabaseCount('hotel_translation_requests', 0);
        $this->assertNull(HotelPresentation::localized($source));
        $this->assertNull(HotelPresentation::localized($source));
        $this->assertDatabaseCount('hotel_translation_requests', 1);
        DB::table('translation_memory')->insert([
            'source_hash' => TranslationFields::hash($source),
            'translations' => json_encode(['en' => $source, 'ar' => 'وصف الفندق', 'fr' => 'Description de l’hôtel']),
            'source_language' => 'en', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->assertSame('وصف الفندق', HotelPresentation::localized($source));
        $this->assertSame(1, HotelPresentation::work(5));
        $this->assertDatabaseCount('hotel_translation_requests', 0);
        Http::assertNothingSent();
    }

    public function test_supplier_facilities_are_grouped_translated_and_not_invented(): void
    {
        app()->setLocale('ar');
        $groups = HotelPresentation::facilityGroups([
            'Total number of rooms', 'Hotel', 'Check-in hour', 'Smoke detector',
            'SMOKE DETECTOR', 'Visa', 'Wi-fi', 'Room service',
        ]);
        $this->assertSame(['Guest services', 'Comfort and accessibility', 'Safety and security', 'Accepted payment methods'], array_keys($groups));
        $this->assertSame([['label' => 'كاشف دخان', 'original' => 'Smoke detector']], $groups['Safety and security']);
        $this->assertSame(__('Visa'), $groups['Accepted payment methods'][0]['label']);
        $this->assertDatabaseCount('hotel_translation_requests', 0);

        app()->setLocale('fr');
        $this->assertSame('Détecteur de fumée', HotelPresentation::facilityGroups(['Smoke detector'])['Safety and security'][0]['label']);
    }

    public function test_hotelbeds_facilities_exclude_explicitly_unavailable_amenities(): void
    {
        Http::fake();
        \Illuminate\Support\Facades\Cache::put('hb-test-facility-dictionary', ['10:1' => 'Smoke detector'], 60);
        $service = app(\App\Services\HotelbedsService::class);
        $this->assertSame(['Wi-fi', 'Smoke detector'], $service->facilities(['facilities' => [
            ['description' => ['content' => 'Wi-fi'], 'indYesOrNo' => true],
            ['description' => ['content' => 'Swimming pool'], 'indYesOrNo' => false],
            ['facilityGroupCode' => 10, 'facilityCode' => 1, 'indYesOrNo' => true],
        ]]));
        Http::assertNothingSent();
    }

    public function test_admin_login_is_localized_in_arabic_and_french(): void
    {
        $this->withSession(['visit_locale' => 'ar'])->get('/admin/login')->assertOk()
            ->assertSee('تسجيل دخول الإدارة')->assertDontSee('Administrator sign in')
            ->assertSee('dir="rtl"', false);
        $this->withSession(['visit_locale' => 'fr'])->get('/admin/login')->assertOk()
            ->assertSee('Connexion administrateur')->assertSee('dir="ltr"', false);
    }

    public function test_authentication_failure_message_is_localized(): void
    {
        app()->setLocale('ar');
        $this->assertSame('البريد الإلكتروني أو كلمة المرور غير صحيحة.', trans('auth.failed'));
        app()->setLocale('fr');
        $this->assertSame('L’adresse e-mail ou le mot de passe est incorrect.', trans('auth.failed'));
    }

    public function test_home_links_to_restaurants_and_tour_guides(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('home-restaurants-title', false)
            ->assertSee('home-guides-title', false)
            ->assertSee(route('public.catalog.restaurants'))
            ->assertSee(route('public.plan-tour-guides'));
    }
}
