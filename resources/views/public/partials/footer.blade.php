<footer class="siteFooter" id="site-footer">
<div class="footerContainer">
<div class="footerTop">
<div class="footerBrand">
<a aria-label="{{ __('Visit Jordan Home') }}" class="footerLogo" href="{{ url('/') }}">
<span>
        {{ __('visit') }}
       </span>
<strong>
        {{ __('JORDAN') }}
       </strong>
</a>
<p class="footerDescription">
       {{ __('Discover the beauty, history and culture of Jordan.') }}
      </p>
</div>
<div class="footerSocial"><a href="{{ route('ai.chat') }}">{{ __('Plan with Visit Jordan AI') }} ↗</a></div>
</div>
<nav aria-label="{{ __('Footer navigation') }}" class="footerNavigation">
<div class="footerColumn">
<h3>
       {{ __('Explore') }}
      </h3>
<a href="/about/governorates">
       {{ __('Governorates') }}
      </a>
<a href="/things-to-do">
       {{ __('Things to Do') }}
      </a>
<a href="/events">
       {{ __('Events') }}
      </a>
</div>
<div class="footerColumn">
<h3>
       {{ __('Plan Your Trip') }}
      </h3>
<a href="/plan/hotels">
       {{ __('Hotels') }}
      </a>
<a href="/plan/tour-guides">
       {{ __('Tour Guides') }}
      </a>
<a href="/plan/getting-around">
       {{ __('Getting Around') }}
      </a>
</div>
<div class="footerColumn">
<h3>
       {{ __('Information') }}
      </h3>
<a href="/about">
       {{ __('About Jordan') }}
      </a>
<a href="{{ route('public.plan-getting-here') }}">{{ __('Getting Here') }}</a><a href="{{ route('public.currency-converter') }}">{{ __('Currency Converter') }}</a>
</div>
<div class="footerColumn"><h3>{{ __("Business owners") }}</h3><a href="{{ auth()->user()?->isOwner() ? route('owner.dashboard') : route('owner.login') }}">{{ __("Business owner? Log in or create an account") }}</a></div>
</nav>
<div class="footerBottom">
<p class="footerCopyright">
      © {{ date('Y') }} {{ __('Visit Jordan') }}. {{ __('All Rights Reserved.') }}
     </p>
</div>
</div>
</footer>