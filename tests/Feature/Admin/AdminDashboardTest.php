<?php

namespace Tests\Feature\Admin;

use App\Models\Booking;
use App\Models\Company;
use App\Models\Governorate;
use App\Models\Hotel;
use App\Models\Owner;
use App\Models\Payment;
use App\Models\Place;
use App\Models\PlaceCategory;
use App\Models\Review;
use App\Models\TourismProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->admin()->create();

        Sanctum::actingAs($admin);

        return $admin;
    }

    public static function endpoints(): array
    {
        return array_map(
            fn ($endpoint) => [$endpoint],
            [
                'dashboard',
                'me',
                'users',
                'owners',
                'governorates',
                'places',
                'place-categories',
                'events',
                'event-categories',
                'foods',
                'traditions',
                'companies',
                'hotels',
                'restaurants',
                'tour-guides',
                'tourism-programs',
                'program-activities',
                'bookings',
                'payments',
                'reviews',
            ]
        );
    }

    #[DataProvider('endpoints')]
    public function test_admin_endpoints(string $endpoint): void
    {
        $this->admin();

        $this->getJson('/api/admin/'.$endpoint)
            ->assertOk();
    }

    #[DataProvider('endpoints')]
    public function test_guest_is_blocked(string $endpoint): void
    {
        $this->getJson('/api/admin/'.$endpoint)
            ->assertUnauthorized();
    }

    #[DataProvider('endpoints')]
    public function test_normal_user_is_blocked(string $endpoint): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/admin/'.$endpoint)
            ->assertForbidden();
    }

    public function test_owner_is_blocked(): void
    {
        Sanctum::actingAs(User::factory()->owner()->create());

        $this->getJson('/api/admin/dashboard')
            ->assertForbidden();
    }

    public function test_inactive_admin_is_blocked(): void
    {
        Sanctum::actingAs(
            User::factory()->admin()->inactive()->create()
        );

        $this->getJson('/api/admin/dashboard')
            ->assertForbidden();
    }

    public function test_unverified_admin_is_blocked(): void
    {
        Sanctum::actingAs(
            User::factory()->admin()->unverified()->create()
        );

        $this->getJson('/api/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_web_login(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin);

        $this->get('/admin/dashboard')->assertOk();

        $this->post('/admin/logout')->assertRedirect('/admin/login');

        $this->assertGuest();
    }

    public function test_dashboard_statistics(): void
    {
        $this->admin();

        User::factory()->count(3)->create();

        Governorate::create([
            'name' => ['en' => 'Amman'],
            'slug' => 'amman',
        ]);

        $this->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonPath('statistics.users', 3)
            ->assertJsonPath('statistics.governorates', 1)
            ->assertJsonStructure([
                'statistics',
                'recent_bookings',
                'recent_users',
                'recent_owners',
            ]);
    }

    public static function resources(): array
    {
        return array_map(
            fn ($resource) => [$resource],
            [
                'governorates',
                'place-categories',
                'places',
                'event-categories',
                'events',
                'foods',
                'traditions',
                'companies',
                'hotels',
                'restaurants',
                'tour-guides',
                'tourism-programs',
                'program-activities',
            ]
        );
    }

    private function payload(string $resource): array
    {
        $name = ['name' => ['en' => 'Test Record']];

        $governorate = Governorate::firstOrCreate(
            ['slug' => 'test-amman'],
            ['name' => ['en' => 'Amman']]
        );

        $owner = Owner::create([
            'user_id' => User::factory()->owner()->create()->id,
            'business_name' => 'Test Business',
        ]);

        $company = Company::create([
            'name' => ['en' => 'Test Company'],
            'type' => 'tourism',
            'owner_id' => $owner->id,
        ]);

        $program = TourismProgram::create([
            'name' => ['en' => 'Test Program'],
            'company_id' => $company->id,
            'duration_days' => 2,
            'price_per_person' => 50,
        ]);

        return match ($resource) {

            'governorates',
            'place-categories',
            'event-categories' => $name + [
                'slug' => 'test-record',
            ],

            'places' => $name + [
                'slug' => 'test-place',
                'governorate_id' => $governorate->id,
                'entrance_fee' => 5,
            ],

            'events' => $name + [
                'slug' => 'test-event',
                'governorate_id' => $governorate->id,
                'start_date' => now()->addDays(2)->toDateString(),
                'end_date' => now()->addDays(3)->toDateString(),
            ],

            'foods', 'traditions' => $name,

            'companies' => $name + [
                'type' => 'tourism',
            ],

            'hotels' => $name + [
                'governorate_id' => $governorate->id,
                'stars' => 4,
            ],

            'restaurants' => $name + [
                'governorate_id' => $governorate->id,
                'average_meal_price' => 10,
            ],

            'tour-guides' => [
                'owner_id' => $owner->id,
                'first_name' => 'Test',
                'last_name' => 'Guide',
                'languages' => ['en', 'ar'],
                'price' => 40,
                'price_unit' => 'day',
            ],

            'tourism-programs' => $name + [
                'company_id' => $company->id,
                'duration_days' => 2,
                'price_per_person' => 100,
            ],

            'program-activities' => $name + [
                'tourism_program_id' => $program->id,
                'day_number' => 1,
                'activity_order' => 1,
            ],
        };
    }

    #[DataProvider('resources')]
    public function test_resource_crud(string $resource): void
    {
        $this->admin();

        $url = '/api/admin/'.$resource;
        $payload = $this->payload($resource);

        // CREATE
        $response = $this->postJson($url, $payload)
            ->assertCreated();

        $id = $response->json('data.id');

        $this->assertNotNull($id);

        $table = str_replace('-', '_', $resource);

        $this->assertDatabaseHas($table, ['id' => $id]);

        // READ
        $this->getJson("$url/$id")
            ->assertOk()
            ->assertJsonPath('data.id', $id);

        // UPDATE
        if ($resource === 'tour-guides') {
            $payload['first_name'] = 'Updated';
            $field = 'first_name';
        } else {
            $payload['name']['en'] = 'Updated';
            $field = 'name.en';
        }

        $this->putJson("$url/$id", $payload)
            ->assertOk()
            ->assertJsonPath("data.$field", 'Updated');

        // SEARCH
        $this->getJson("$url?search=Updated")
            ->assertOk()
            ->assertJsonFragment(['id' => $id]);

        // DELETE
        $this->deleteJson("$url/$id")
            ->assertOk();

        $this->assertDatabaseMissing($table, ['id' => $id]);

        $this->getJson("$url/$id")
            ->assertNotFound();
    }

    #[DataProvider('resources')]
    public function test_required_validation(string $resource): void
    {
        $this->admin();

        $this->postJson('/api/admin/'.$resource, [])
            ->assertUnprocessable();
    }

    public function test_duplicate_slug_is_rejected(): void
    {
        $this->admin();

        $payload = [
            'name' => ['en' => 'Historical'],
            'slug' => 'historical',
        ];

        $this->postJson('/api/admin/place-categories', $payload)
            ->assertCreated();

        $this->postJson('/api/admin/place-categories', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('slug');
    }

    public function test_filtering_and_pagination(): void
    {
        $this->admin();

        foreach (range(1, 5) as $i) {
            PlaceCategory::create([
                'name' => ['en' => "Category $i"],
                'slug' => "category-$i",
                'is_active' => $i <= 3,
            ]);
        }

        $this->getJson(
            '/api/admin/place-categories?is_active=1&per_page=2'
        )
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('total', 3)
            ->assertJsonPath('last_page', 2);
    }

    public function test_owner_approval(): void
    {
        $admin = $this->admin();

        $owner = Owner::create([
            'user_id' => User::factory()->owner()->create()->id,
            'business_name' => 'Travel Company',
        ]);

        $url = "/api/admin/owners/{$owner->id}/approval";

        $this->patchJson($url, [
            'approval_status' => 'rejected',
        ])->assertUnprocessable();

        $this->patchJson($url, [
            'approval_status' => 'approved',
        ])->assertOk()
            ->assertJsonPath('data.approval_status', 'approved');

        $this->assertDatabaseHas('owners', [
            'id' => $owner->id,
            'approval_status' => 'approved',
            'reviewed_by' => $admin->id,
        ]);
    }

    public function test_company_requires_approved_owner(): void
    {
        $this->admin();

        $owner = Owner::create([
            'user_id' => User::factory()->owner()->create()->id,
        ]);

        $company = Company::create([
            'owner_id' => $owner->id,
            'name' => ['en' => 'Company'],
            'type' => 'tourism',
        ]);

        $url = "/api/admin/companies/{$company->id}/approval";

        $this->patchJson($url, [
            'approval_status' => 'approved',
        ])->assertUnprocessable();

        $owner->forceFill([
            'approval_status' => 'approved',
        ])->save();

        $this->patchJson($url, [
            'approval_status' => 'approved',
        ])->assertOk()
            ->assertJsonPath('data.approval_status', 'approved');
    }

    public function test_user_deactivation_revokes_tokens(): void
    {
        $this->admin();

        $user = User::factory()->create();

        $user->createToken('test-token');

        $this->patchJson("/api/admin/users/{$user->id}/status", [
            'is_active' => false,
        ])->assertOk();

        $this->assertFalse($user->fresh()->is_active);
        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_admin_cannot_be_disabled(): void
    {
        $admin = $this->admin();

        $this->patchJson("/api/admin/users/{$admin->id}/status", [
            'is_active' => false,
        ])->assertForbidden();
    }

    private function booking(): Booking
    {
        $governorate = Governorate::create([
            'name' => ['en' => 'Amman'],
            'slug' => 'amman-booking',
        ]);

        $hotel = Hotel::create([
            'governorate_id' => $governorate->id,
            'name' => ['en' => 'Test Hotel'],
        ]);

        return Booking::forceCreate([
            'user_id' => User::factory()->create()->id,
            'hotel_id' => $hotel->id,
            'booking_type' => 'hotel',
            'booking_source' => 'local',
            'total_amount' => 100,
            'currency' => 'JOD',
            'status' => 'pending',
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDays(2),
        ]);
    }

    public function test_booking_can_be_cancelled(): void
    {
        $this->admin();

        $booking = $this->booking();

        $this->patchJson(
            "/api/admin/bookings/{$booking->id}/status",
            ['status' => 'cancelled']
        )->assertOk()
            ->assertJsonPath('data.status', 'cancelled');

        $this->assertNotNull($booking->fresh()->cancelled_at);
    }

    public function test_invalid_booking_transition(): void
    {
        $this->admin();

        $booking = $this->booking();

        $this->patchJson(
            "/api/admin/bookings/{$booking->id}/status",
            ['status' => 'completed']
        )->assertUnprocessable();
    }

    public function test_paid_booking_requires_refund(): void
    {
        $this->admin();

        $booking = $this->booking();

        Payment::forceCreate([
            'booking_id' => $booking->id,
            'provider' => 'stripe',
            'amount' => 100,
            'currency' => 'JOD',
            'status' => 'paid',
        ]);

        $this->patchJson(
            "/api/admin/bookings/{$booking->id}/status",
            ['status' => 'cancelled']
        )->assertConflict();
    }

    public function test_review_visibility(): void
    {
        $this->admin();

        $booking = $this->booking();

        $booking->forceFill(['status' => 'completed'])->save();

        $review = Review::create([
            'booking_id' => $booking->id,
            'rating' => 5,
            'comment' => 'Excellent',
            'is_active' => true,
        ]);

        $this->patchJson("/api/admin/reviews/{$review->id}/status", [
            'is_active' => false,
        ])->assertOk();

        $this->assertFalse($review->fresh()->is_active);
    }

    public function test_place_category_relationship(): void
    {
        $this->admin();

        $category = PlaceCategory::create([
            'name' => ['en' => 'Historical'],
            'slug' => 'historical',
        ]);

        $payload = $this->payload('places');

        $payload['category_ids'] = [$category->id];

        $response = $this->postJson('/api/admin/places', $payload)
            ->assertCreated();

        $placeId = $response->json('data.id');

        $this->assertDatabaseHas('place_place_category', [
            'place_id' => $placeId,
            'place_category_id' => $category->id,
        ]);

        $this->assertSame(
            $category->id,
            Place::findOrFail($placeId)->categories->first()->id
        );
    }
}
