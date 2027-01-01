<section class="vj-home-bookings" aria-labelledby="home-flights-title">
    <div class="vj-home-booking-inner">
        <div class="vj-home-booking-image">
            <img src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingHere/aliaAirPort.png') }}" loading="lazy" decoding="async" alt="{{ __('Queen Alia International Airport') }}">
        </div>
        <div class="vj-home-booking-copy">
            <span class="vj-home-booking-kicker">{{ __('Flights') }}</span>
            <h2 id="home-flights-title">{{ __('Your journey to Jordan starts here') }}</h2>
            <p>{{ __('Explore flight offers and book your journey directly through Visit Jordan.') }}</p>
            @if($airlines->isNotEmpty())
            <ul class="vj-home-booking-providers" aria-label="{{ __('Airlines') }}">
                @foreach($airlines as $airline)
                    <li>{{ \App\Support\PublicContent::text($airline->name) }}</li>
                @endforeach
            </ul>
            @endif
            <div class="vj-home-booking-actions">
                <a class="vj-home-booking-cta" href="{{ route('public.plan-getting-here') }}">{{ __('Search flights') }} <span class="vj-direction-arrow" aria-hidden="true"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;flex-shrink:0;pointer-events:none"><path d="M4 12h16m-6-6 6 6-6 6"/></svg></span></a>
            </div>
        </div>
    </div>
</section>
<section class="vj-home-bookings vj-home-bookings-hotels" aria-labelledby="home-hotels-title">
    <div class="vj-home-booking-inner">
        <div class="vj-home-booking-image">
            <img src="{{ \App\Support\PublicContent::image($bookableHotels->first()?->images, 'images/demo/demo-hotel.webp') }}" loading="lazy" decoding="async" alt="{{ __('Hotels') }}">
        </div>
        <div class="vj-home-booking-copy">
            <span class="vj-home-booking-kicker">{{ __('Hotels') }}</span>
            <h2 id="home-hotels-title">{{ __('A stay for every Jordanian adventure') }}</h2>
            <p>{{ __('Find your ideal hotel, compare available rooms and book your stay through Visit Jordan.') }}</p>
            @if($bookableHotels->isNotEmpty())
            <ul class="vj-home-booking-providers" aria-label="{{ __('Hotels') }}">
                @foreach($bookableHotels as $hotel)
                    <li><a href="{{ route('public.catalog.hotels', ['city'=>$hotel->governorate->slug,'q'=>\App\Support\PublicContent::text($hotel->name),'source'=>'local']) }}">{{ \App\Support\PublicContent::text($hotel->name) }}</a></li>
                @endforeach
            </ul>
            @endif
            <div class="vj-home-booking-actions">
                <a class="vj-home-booking-cta" href="{{ route('public.catalog.hotels') }}">{{ __('Find hotels') }} <span class="vj-direction-arrow" aria-hidden="true"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;flex-shrink:0;pointer-events:none"><path d="M4 12h16m-6-6 6 6-6 6"/></svg></span></a>
            </div>
        </div>
    </div>
</section>

<section class="vj-home-bookings" aria-labelledby="home-restaurants-title">
    <div class="vj-home-booking-inner">
        <div class="vj-home-booking-image">
            <img src="{{ \App\Support\PublicContent::image($bookableRestaurants->first()?->images, 'images/demo/demo-restaurant.jpg') }}" loading="lazy" decoding="async" alt="{{ __('Restaurants') }}">
        </div>
        <div class="vj-home-booking-copy">
            <span class="vj-home-booking-kicker">{{ __('Restaurants') }}</span>
            <h2 id="home-restaurants-title">{{ __('Discover Jordan through its flavours') }}</h2>
            <p>{{ __('Explore local restaurants and reserve a table with participating restaurants through Visit Jordan.') }}</p>
            @if($bookableRestaurants->isNotEmpty())
            <ul class="vj-home-booking-providers" aria-label="{{ __('Restaurants') }}">
                @foreach($bookableRestaurants as $restaurant)
                    <li><a href="{{ route('public.catalog-detail', ['kind'=>'restaurant','id'=>$restaurant->id]) }}">{{ \App\Support\PublicContent::text($restaurant->name) }}</a></li>
                @endforeach
            </ul>
            @endif
            <div class="vj-home-booking-actions">
                <a class="vj-home-booking-cta" href="{{ route('public.catalog.restaurants') }}">{{ __('Find restaurants') }} <span class="vj-direction-arrow" aria-hidden="true"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;flex-shrink:0;pointer-events:none"><path d="M4 12h16m-6-6 6 6-6 6"/></svg></span></a>
            </div>
        </div>
    </div>
</section>
<section class="vj-home-bookings vj-home-bookings-hotels" aria-labelledby="home-guides-title">
    <div class="vj-home-booking-inner">
        <div class="vj-home-booking-image">
            <img src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/guides/Guide.png') }}" loading="lazy" decoding="async" alt="{{ __('Tour guides') }}">
        </div>
        <div class="vj-home-booking-copy">
            <span class="vj-home-booking-kicker">{{ __('Tour guides') }}</span>
            <h2 id="home-guides-title">{{ __('See Jordan through local eyes') }}</h2>
            <p>{{ __('Find a local guide, explore their expertise and request a guided experience through Visit Jordan.') }}</p>
            @if($bookableGuides->isNotEmpty())
            <ul class="vj-home-booking-providers" aria-label="{{ __('Tour guides') }}">
                @foreach($bookableGuides as $guide)
                    <li><a href="{{ route('public.plan-tour-guides-details', ['id'=>$guide->id]) }}">{{ $guide->first_name }} {{ $guide->last_name }}</a></li>
                @endforeach
            </ul>
            @endif
            <div class="vj-home-booking-actions">
                <a class="vj-home-booking-cta" href="{{ route('public.plan-tour-guides') }}">{{ __('Find tour guides') }} <span class="vj-direction-arrow" aria-hidden="true"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;flex-shrink:0;pointer-events:none"><path d="M4 12h16m-6-6 6 6-6 6"/></svg></span></a>
            </div>
        </div>
    </div>
</section>
