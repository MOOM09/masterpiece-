<header class="siteHeader">
<!-- Top Bar -->
<div class="topBar">
<a class="siteName" href="{{ url('/') }}">
     Visit Jordan
    </a>
<div class="languageSelector">@include('public.partials.language-switcher')</div>
</div>
<!-- Main Navbar -->
<nav aria-label="Main navigation" class="mainNavbar">
<!-- Logo -->
<a class="navLogo" href="{{ url('/') }}">
<span>
      visit
     </span>
<strong>
      JORDAN
     </strong>
</a>
<!-- Navigation Links -->
<ul class="navLinks">
<li class="aboutDropdown">
<details class="aboutDetails" id="aboutMenu" name="visitJordanMenus">
<summary class="aboutDropdownBtn">
        {{ __('About') }}
       </summary>
<div class="aboutMegaMenu">
<div class="aboutMegaInner">
<div class="aboutMegaLinks">
<a href="/about">
           {{ __('About Jordan') }}
          </a>
<a href="/about/geography">
           {{ __('Our Geography') }}
          </a>
<a href="/about/history">
           {{ __('Our History') }}
          </a>
<a href="/about/governorates">
           {{ __('Governorates') }}
          </a>
<a href="/about/traditions">
           {{ __('Our Traditions') }}
          </a>
<a href="/about/cuisine">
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
<div aria-label="Photo placeholder" class="aboutMegaPhoto" role="img">
</div>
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
<a href="/plan/getting-here">
           {{ __('Getting Here') }}
          </a>
<a href="/plan/getting-around">
           {{ __('Getting Around') }}
          </a>
<a href="/plan/hotels">
           {{ __('Hotels') }}
          </a>
<a href="/plan/tour-guides">
           {{ __('Tour Guides') }}
          </a>
<a href="/plan/tourism-companies">
           {{ __('Tourism Companies') }}
          </a>
<a href="/plan/tourism-programs">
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
<div aria-label="Photo placeholder" class="aboutMegaPhoto" role="img">
</div>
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
<a href="/things-to-do/art-culture">
           {{ __('Art & Culture') }}
          </a>
<a href="/things-to-do/beaches">
           {{ __('Beaches') }}
          </a>
<a href="/things-to-do/family">
           {{ __('Family') }}
          </a>
<a href="/things-to-do/restaurants">
           {{ __('Restaurants') }}
          </a>
<a href="/things-to-do/historical-sites">
           {{ __('Historical Sites') }}
          </a>
<a href="/things-to-do/shopping">
           {{ __('Shopping') }}
          </a>
<a href="/things-to-do/sports">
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
<div aria-label="Photo placeholder" class="aboutMegaPhoto" role="img">
</div>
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
<a class="vj-auth-name" href="{{ route('bookings.index') }}">{{ __('My bookings') }}</a><a class="vj-auth-name" href="{{ route('traveler.profile') }}">{{ auth()->user()->first_name }}</a>
<form action="{{ route('logout') }}" class="vj-logout" method="POST">@csrf <button type="submit">{{ __('Log out') }}</button></form>
@endif
@endguest
</div>
<!-- Mobile Menu -->
<button aria-expanded="false" aria-label="Open navigation menu" class="menuToggleBtn" type="button">
      ☰
     </button>
</div>
</nav>
</header>