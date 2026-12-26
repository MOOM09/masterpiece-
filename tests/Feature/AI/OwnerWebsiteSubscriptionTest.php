<?php

namespace Tests\Feature\AI;

use App\Models\OwnerWebsite;
use Tests\TestCase;

class OwnerWebsiteSubscriptionTest extends TestCase
{
    public function test_subscription_configuration(): void
    {
        $this->assertSame(3, config('site_studio.trial_months'));
        $this->assertSame('USD', config('site_studio.currency'));

        $this->assertSame(
            [1 => 15, 3 => 40, 6 => 70, 12 => 120],
            array_map(
                fn ($plan) => $plan['price'],
                config('site_studio.plans')
            )
        );
    }

    public function test_active_trial_allows_access(): void
    {
        $website = new OwnerWebsite;
        $website->is_active = true;
        $website->is_published = true;
        $website->trial_started_at = now();
        $website->trial_ends_at = now()->addMonthsNoOverflow(3);

        $this->assertTrue($website->hasAccess());
    }

    public function test_expired_trial_blocks_access(): void
    {
        $website = new OwnerWebsite;
        $website->is_active = true;
        $website->is_published = true;
        $website->trial_ends_at = now()->subDay();

        $this->assertFalse($website->hasAccess());
    }

    public function test_paid_subscription_restores_access(): void
    {
        $website = new OwnerWebsite;
        $website->is_active = true;
        $website->is_published = true;
        $website->trial_ends_at = now()->subDay();
        $website->paid_until = now()->addMonth();

        $this->assertTrue($website->hasAccess());
    }

    public function test_disabled_site_is_blocked_even_if_paid(): void
    {
        $website = new OwnerWebsite;
        $website->is_active = false;
        $website->is_published = true;
        $website->paid_until = now()->addYear();

        $this->assertFalse($website->hasAccess());
    }

    public function test_unpublished_site_is_blocked_even_if_paid(): void
    {
        $website = new OwnerWebsite;
        $website->is_active = true;
        $website->is_published = false;
        $website->paid_until = now()->addYear();

        $this->assertFalse($website->hasAccess());
    }

    public function test_guest_cannot_access_owner_studio(): void
    {
        $this->get(route('owner.site-studio.index'))
            ->assertRedirect();
    }

    public function test_guest_cannot_access_admin_management(): void
    {
        $this->get(route('admin.owner-sites.index'))
            ->assertRedirect();
    }
}
