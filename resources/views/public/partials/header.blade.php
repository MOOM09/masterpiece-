@php($navImages = \App\Support\PageImages::navigation())
<header class="siteHeader">
<!-- Top Bar -->
<div class="topBar">
<a class="siteName" href="{{ url('/') }}">
     {{ __('Visit Jordan') }}
    </a>
<div class="languageSelector">@include('public.partials.language-switcher')</div>
</div>
<!-- Main Navbar -->
<nav aria-label="{{ __('Main navigation') }}" class="mainNavbar">
<!-- Logo -->
<a class="navLogo" href="{{ url('/') }}">
<span>
      {{ __('visit') }}
     </span>
<strong>
      {{ __('JORDAN') }}
     </strong>
</a>
<!-- Navigation Links -->
<ul class="navLinks" id="vj-main-links">
<li class="aboutDropdown">
<details class="aboutDetails" id="aboutMenu" name="visitJordanMenus">
<summary class="aboutDropdownBtn">
        {{ __('About') }}
       </summary>
<div class="aboutMegaMenu">
<div class="aboutMegaInner">
<div class="aboutMegaLinks">
<a href="/about" data-preview="{{ \App\Support\SiteImage::url($navImages['/about']) }}">
           {{ __('About Jordan') }}
          </a>
<a href="/about/geography" data-preview="{{ \App\Support\SiteImage::url($navImages['/about/geography']) }}">
           {{ __('Our Geography') }}
          </a>
<a href="/about/history" data-preview="{{ \App\Support\SiteImage::url($navImages['/about/history']) }}">
           {{ __('Our History') }}
          </a>
<a href="/about/governorates" data-preview="{{ \App\Support\SiteImage::url($navImages['/about/governorates']) }}">
           {{ __('Governorates') }}
          </a>
<a href="/about/traditions" data-preview="{{ \App\Support\SiteImage::url($navImages['/about/traditions']) }}">
           {{ __('Our Traditions') }}
          </a>
<a href="/about/cuisine" data-preview="{{ \App\Support\SiteImage::url($navImages['/about/cuisine']) }}">
           {{ __('Our Cuisine') }}
          </a>
</div>
<div class="aboutMegaFeature">
<h2>
           {{ __('About') }}
          </h2>
<p>
           {{ __('Explore Jordan and discover more.') }}
          </p>
<div class="aboutMegaPhoto"><img alt="" loading="lazy" decoding="async" hidden></div>
</div>
</div>
</div>
</details>
</li>
<li class="aboutDropdown">
<details class="aboutDetails" id="planMenu" name="visitJordanMenus">
<summary class="aboutDropdownBtn">
        {{ __('Plan Your Trip') }}
       </summary>
<div class="aboutMegaMenu">
<div class="aboutMegaInner">
<div class="aboutMegaLinks">
<a href="/plan/getting-here" data-preview="{{ \App\Support\SiteImage::url($navImages['/plan/getting-here']) }}">
           {{ __('Getting Here') }}
          </a>
<a href="/plan/getting-around" data-preview="{{ \App\Support\SiteImage::url($navImages['/plan/getting-around']) }}">
           {{ __('Getting Around') }}
          </a>
<a href="/plan/hotels" data-preview="{{ \App\Support\SiteImage::url($navImages['/plan/hotels']) }}">
           {{ __('Hotels') }}
          </a>
<a href="/plan/tour-guides" data-preview="{{ \App\Support\SiteImage::url($navImages['/plan/tour-guides']) }}">
           {{ __('Tour Guides') }}
          </a>
<a href="/plan/tourism-companies" data-preview="{{ \App\Support\SiteImage::url($navImages['/plan/tourism-companies']) }}">
           {{ __('Tourism Companies') }}
          </a>
<a href="/plan/tourism-programs" data-preview="{{ \App\Support\SiteImage::url($navImages['/plan/tourism-programs']) }}">
           {{ __('Tourism Programs') }}
          </a>
</div>
<div class="aboutMegaFeature">
<h2>
           {{ __('Plan Your Trip') }}
          </h2>
<p>
           {{ __('Explore Jordan and discover more.') }}
          </p>
<div class="aboutMegaPhoto"><img alt="" loading="lazy" decoding="async" hidden></div>
</div>
</div>
</div>
</details>
</li>
<li class="aboutDropdown">
<details class="aboutDetails" id="thingsMenu" name="visitJordanMenus">
<summary class="aboutDropdownBtn">
        {{ __('Things To Do') }}
       </summary>
<div class="aboutMegaMenu">
<div class="aboutMegaInner">
<div class="aboutMegaLinks">
<a href="/things-to-do/art-culture" data-preview="{{ \App\Support\SiteImage::url($navImages['/things-to-do/art-culture']) }}">
           {{ __('Art & Culture') }}
          </a>
<a href="/things-to-do/beaches" data-preview="{{ \App\Support\SiteImage::url($navImages['/things-to-do/beaches']) }}">
           {{ __('Beaches') }}
          </a>
<a href="/things-to-do/family" data-preview="{{ \App\Support\SiteImage::url($navImages['/things-to-do/family']) }}">
           {{ __('Family') }}
          </a>
<a href="/things-to-do/restaurants" data-preview="{{ \App\Support\SiteImage::url($navImages['/things-to-do/restaurants']) }}">
           {{ __('Restaurants') }}
          </a>
<a href="/things-to-do/historical-sites" data-preview="{{ \App\Support\SiteImage::url($navImages['/things-to-do/historical-sites']) }}">
           {{ __('Historical Sites') }}
          </a>
<a href="/things-to-do/shopping" data-preview="{{ \App\Support\SiteImage::url($navImages['/things-to-do/shopping']) }}">
           {{ __('Shopping') }}
          </a>
<a href="/things-to-do/sports" data-preview="{{ \App\Support\SiteImage::url($navImages['/things-to-do/sports']) }}">
           {{ __('Sports') }}
          </a>
</div>
<div class="aboutMegaFeature">
<h2>
           {{ __('Things To Do') }}
          </h2>
<p>
           {{ __('Explore Jordan and discover more.') }}
          </p>
<div class="aboutMegaPhoto"><img alt="" loading="lazy" decoding="async" hidden></div>
</div>
</div>
</div>
</details>
</li>
<li class="aboutDropdown">
<a class="navLink" href="/events">
    {{ __('Jordan Events') }}
</a>
</li>
<li>
<a href="/currency-converter">
       {{ __('Currency Converter') }}
      </a>
</li>
</ul>
<!-- Right Actions -->
<div class="navActions">
<!-- Profile Dropdown -->
<div class="vj-auth-actions">
@guest
<a class="vj-signin" href="{{ route('login') }}">{{ __('Log in') }}</a><a class="vj-signup" href="{{ route('register') }}">{{ __('Sign up') }}</a>
@else
@if(auth()->user()->isAdmin())
<a class="vj-auth-name" href="{{ route('dashboard') }}">{{ __('Admin panel') }}</a>
<form action="{{ route('admin.logout') }}" class="vj-logout" method="POST">@csrf <button type="submit">{{ __('Log out') }}</button></form>
@else
@if(auth()->user()->isOwner())
<a class="vj-auth-name" href="{{ route('owner.dashboard') }}">{{ __('Owner Dashboard') }}</a>
@else
<details class="vj-traveler-menu" name="visitJordanMenus">
<summary aria-label="{{ __('MY ACCOUNT') }}">@if(auth()->user()->avatar)<img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="">@else{{ mb_strtoupper(mb_substr(auth()->user()->first_name,0,1).mb_substr(auth()->user()->last_name,0,1)) }}@endif</summary>
<div class="vj-traveler-popup">
<div class="vj-traveler-identity"><span class="vj-profile-avatar">@if(auth()->user()->avatar)<img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="">@else{{ mb_strtoupper(mb_substr(auth()->user()->first_name,0,1).mb_substr(auth()->user()->last_name,0,1)) }}@endif</span><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></div>
<a href="{{ route('bookings.index') }}"><span aria-hidden="true">&#9638;</span>{{ __('My bookings') }}</a>
<a href="{{ route('favorites.index') }}"><span aria-hidden="true">&#9825;</span>{{ __('Favorites') }}</a>
<a href="{{ route('traveler.profile') }}"><span aria-hidden="true">&#9673;</span>{{ __('Your profile') }}</a>
<a href="{{ route('visit.notifications') }}"><span aria-hidden="true">&#9881;</span>{{ __('Notifications & preferences') }}</a>
<form action="{{ route('logout') }}" method="POST">@csrf<button type="submit"><span aria-hidden="true">&#8618;</span>{{ __('Log out') }}</button></form>
</div></details>
@endif
@if(auth()->user()->isOwner())
<form action="{{ route('logout') }}" class="vj-logout" method="POST">@csrf <button type="submit">{{ __('Log out') }}</button></form>
@endif
@endif
@endguest
</div>
<!-- Mobile Menu -->
<button aria-expanded="false" aria-controls="vj-main-links" aria-label="{{ __('Menu') }}" class="menuToggleBtn" type="button">
      <svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;flex-shrink:0;pointer-events:none"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
     </button>
</div>
</nav>
</header>