<?php

namespace Tests\Feature;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class ServiceBladeComponentsTest extends TestCase
{
    public function test_service_hero_preserves_heading_slots_and_escapes_data(): void
    {
        $html = Blade::render(
            '<x-public.service-hero><x-slot name="eyebrow">VISIT JORDAN</x-slot>{{ $heading }}<x-slot name="description">Travel details</x-slot></x-public.service-hero>',
            ['heading' => 'Hotels & <places>']
        );

        $this->assertStringContainsString('class="vj-hotel-hero vj-photo-cover"', $html);
        $this->assertStringContainsString('<span>VISIT JORDAN</span>', $html);
        $this->assertStringContainsString('<h1>Hotels &amp; &lt;places&gt;</h1>', $html);
        $this->assertStringContainsString('<p>Travel details</p>', $html);

        $minimal = Blade::render('<x-public.service-hero>My bookings</x-public.service-hero>');
        $this->assertStringContainsString('<h1>My bookings</h1>', $minimal);
        $this->assertStringNotContainsString('<span>', $minimal);
        $this->assertStringNotContainsString('<p>', $minimal);
    }

    public function test_service_styles_keep_order_and_version_suffix(): void
    {
        $html = Blade::render('<x-public.service-styles :styles="[\'hotel-booking\', \'programs\', \'guides\']" />');
        $this->assertMatchesRegularExpression('~hotel-booking\\.css\\?v=1.*programs\\.css\\?v=1.*guides\\.css\\?v=1~s', $html);

        $unversioned = Blade::render('<x-public.service-styles :styles="[\'hotel-booking\']" :versioned="false" />');
        $this->assertStringContainsString('hotel-booking.css"', $unversioned);
        $this->assertStringNotContainsString('?v=1', $unversioned);
    }

    public function test_service_pagination_retains_links_and_page_count(): void
    {
        app()->setLocale('en');

        $paginator = new LengthAwarePaginator([], 30, 10, 2, ['path' => '/bookings']);
        $html = Blade::render('<x-public.service-pagination :paginator="$paginator" />', compact('paginator'));

        $this->assertMatchesRegularExpression('~<span[^>]*aria-current="page"[^>]*>2</span>~', $html);
        $this->assertStringContainsString('/bookings?page=1', $html);
        $this->assertStringContainsString('/bookings?page=3', $html);
        $this->assertStringContainsString('aria-label="Previous"', $html);
        $this->assertStringContainsString('aria-label="Next"', $html);

        $paginator = new LengthAwarePaginator([], 0, 10, 1, ['path' => '/bookings']);
        $html = Blade::render('<x-public.service-pagination :paginator="$paginator" />', compact('paginator'));
        $this->assertStringNotContainsString('<nav', $html);
        $this->assertStringNotContainsString('<a ', $html);
    }

    public function test_service_notice_displays_errors_and_session_status(): void
    {
        $errors = new ViewErrorBag;
        $errors->put('default', new MessageBag(['field' => ['Invalid <value>']]));
        session()->put('status', 'Saved & ready');

        $html = Blade::render(
            '<x-public.service-notice type="status" /><x-public.service-notice type="error" :error-bag="$errors" />',
            compact('errors')
        );

        $this->assertMatchesRegularExpression('~Saved &amp; ready.*Invalid &lt;value&gt;~s', $html);
        session()->forget('status');
        $errors = new ViewErrorBag;
        $html = Blade::render(
            '<x-public.service-notice type="status" /><x-public.service-notice type="error" :error-bag="$errors" />',
            compact('errors')
        );
        $this->assertStringNotContainsString('vj-hotel-alert', $html);
    }
}
