<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Company;
use App\Models\Owner;
use App\Models\Payment;
use App\Models\User;
use App\Services\DynamicTranslation;
use App\Support\BookingPolicy;
use App\Support\TranslationFields;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class UnifiedBookingLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_arabic_input_is_saved_and_identical_source_uses_memory(): void
    {
        config(['gemini.enabled' => true, 'gemini.api_key' => 'test-example', 'visit_jordan.translation_daily_limit' => 150, 'visit_jordan.translation_daily_chars' => 100000]);
        Http::preventStrayRequests();
        Http::fake(['https://generativelanguage.googleapis.com/*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => json_encode(['source_language' => 'ar', 'en' => 'Petra tour', 'ar' => 'جولة في البتراء', 'fr' => 'Visite de Pétra'], JSON_UNESCAPED_UNICODE)]]]]]])]);
        $a = Company::create(['name' => ['en' => 'جولة في البتراء'], 'type' => 'tourism']);
        $b = Company::create(['name' => ['en' => 'جولة في البتراء'], 'type' => 'tourism']);
        $this->assertSame('جولة في البتراء', $a->name['en']);
        $this->assertTrue((bool) $a->translation_pending);
        app(DynamicTranslation::class)->work(10);
        $this->assertSame('Petra tour', $a->fresh()->name['en']);
        $this->assertSame('Visite de Pétra', $b->fresh()->name['fr']);
        $this->assertDatabaseCount('translation_memory', 1);
        Http::assertSentCount(1);
    }

    public function test_manual_translation_is_scoped_and_preserved(): void
    {
        $u = User::factory()->owner()->create();
        $o = Owner::create(['user_id' => $u->id, 'business_name' => 'Test']);
        $o->forceFill(['approval_status' => 'approved'])->save();
        $c = Company::create(['owner_id' => $o->id, 'name' => ['en' => 'Original'], 'type' => 'tourism']);
        $this->actingAs(User::factory()->owner()->create())->put('/translations/company/'.$c->id, ['field' => 'name', 'locale' => 'fr', 'text' => 'Texte manuel'])->assertForbidden();
        $this->actingAs($u)->put('/translations/company/'.$c->id, ['field' => 'name', 'locale' => 'fr', 'text' => 'Texte manuel'])->assertRedirect();
        $c->refresh();
        $c->name = array_replace($c->name, ['en' => 'Updated original']);
        $c->save();
        $this->assertSame('Texte manuel', $c->fresh()->name['fr']);
        $this->assertSame('Updated original', TranslationFields::metadata($c->fresh())['name']['source']);
    }

    public function test_booking_invoice_is_private_and_has_pdf_header(): void
    {
        $u = User::factory()->create();
        $b = new Booking;
        $b->forceFill(['user_id' => $u->id, 'booking_type' => 'flight', 'booking_source' => 'local', 'external_provider' => 'duffel_test_simulation',
            'starts_at' => now()->addDays(7), 'ends_at' => now()->addDays(7)->addHours(3), 'total_amount' => 100, 'currency' => 'JOD',
            'status' => 'confirmed', 'booking_details' => ['test_mode' => true]])->save();
        (new Payment)->forceFill(['booking_id' => $b->id, 'provider' => 'stripe', 'amount' => 100, 'currency' => 'JOD', 'paid_at' => now(), 'status' => 'paid'])->save();
        $this->actingAs(User::factory()->create())->get('/my/bookings/'.$b->id.'/invoice')->assertNotFound();
        $this->actingAs($u)->get('/my/bookings')->assertOk()->assertSee('My bookings');
        $response = $this->get('/my/bookings/'.$b->id.'/invoice')->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $response->getContent());
        $this->assertTrue(BookingPolicy::canCancel($b));
        $b->starts_at = now()->addHours(47);
        $this->assertFalse(BookingPolicy::canCancel($b));
    }

    public function test_language_choice_is_persisted(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->post('/language', ['locale' => 'fr'])->assertRedirect();
        $this->assertSame('fr', $u->fresh()->preferred_language);
        $this->get('/my/bookings')->assertOk()->assertSee('Mes réservations');
    }
}
