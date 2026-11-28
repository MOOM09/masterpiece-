<header class="siteHeader">
<!-- Top Bar -->
<div class="topBar">
<a class="siteName" href="{{ url('/') }}">
     Visit Jordan
    </a>
<div class="languageSelector">
<button class="languageBtn" type="button">
      EN | English
     </button>
<ul class="languageMenu">
<li>
<button type="button">
        English
       </button>
</li>
<li>
<button type="button">
        العربية
       </button>
</li>
<li>
<button type="button">
        Français
       </button>
</li>
</ul>
</div>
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
        About
       </summary>
<div class="aboutMegaMenu">
<div class="aboutMegaInner">
<div class="aboutMegaLinks">
<a href="/about">
           About Jordan
          </a>
<a href="/about/geography">
           Our Geography
          </a>
<a href="/about/history">
           Our History
          </a>
<a href="/about/governorates">
           Governorates
          </a>
<a href="/about/traditions">
           Our Traditions
          </a>
<a href="/about/cuisine">
           Our Cuisine
          </a>
</div>
<div class="aboutMegaFeature">
<h2>
           About
          </h2>
<p>
           Explore Jordan and discover more.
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
        Plan Your Trip
       </summary>
<div class="aboutMegaMenu">
<div class="aboutMegaInner">
<div class="aboutMegaLinks">
<a href="/plan/getting-here">
           Getting Here
          </a>
<a href="/plan/getting-around">
           Getting Around
          </a>
<a href="/plan/hotels">
           Hotels
          </a>
<a href="/plan/tour-guides">
           Tour Guides
          </a>
<a href="/plan/tourism-companies">
           Tourism Companies
          </a>
<a href="/plan/tourism-programs">
           Tourism Programs
          </a>
</div>
<div class="aboutMegaFeature">
<h2>
           Plan Your Trip
          </h2>
<p>
           Explore Jordan and discover more.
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
        Things To Do
       </summary>
<div class="aboutMegaMenu">
<div class="aboutMegaInner">
<div class="aboutMegaLinks">
<a href="/things-to-do/art-culture">
           Art &amp; Culture
          </a>
<a href="/things-to-do/beaches">
           Beaches
          </a>
<a href="/things-to-do/family">
           Family
          </a>
<a href="/things-to-do/restaurants">
           Restaurants
          </a>
<a href="/things-to-do/historical-sites">
           Historical Sites
          </a>
<a href="/things-to-do/shopping">
           Shopping
          </a>
<a href="/things-to-do/sports">
           Sports
          </a>
</div>
<div class="aboutMegaFeature">
<h2>
           Things To Do
          </h2>
<p>
           Explore Jordan and discover more.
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
    Jordan Events
</a>
</li>
<li>
<a href="/currency-converter">
       Currency Converter
      </a>
</li>
</ul>
<!-- Right Actions -->
<div class="navActions">
<!-- Profile Dropdown -->
<div class="vj-auth-actions">
@guest
<a class="vj-signin" href="{{ route('login') }}">Log in</a><a class="vj-signup" href="{{ route('register') }}">Sign up</a>
@else
@if(auth()->user()->isAdmin())
<a class="vj-auth-name" href="{{ route('dashboard') }}">Admin panel</a>
<form action="{{ route('admin.logout') }}" class="vj-logout" method="POST">@csrf <button type="submit">Log out</button></form>
@else
<a class="vj-auth-name" href="{{ route('traveler.profile') }}">{{ auth()->user()->first_name }}</a>
<form action="{{ route('logout') }}" class="vj-logout" method="POST">@csrf <button type="submit">Log out</button></form>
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