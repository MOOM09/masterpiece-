<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>@yield('title')</title>
@yield('page_head')
<link rel="stylesheet" href="{{ asset('css/localization.css') }}">
<link rel="stylesheet" href="{{ asset('css/owner-portal.css') }}?v=19m5f">
@include('public.partials.password-visibility-assets')
</head>
<body class="partner-portal">
@php
    $portalAvatar = auth()->user()->avatar;
    $portalOwner = auth()->user()->owner;
    $portalApproved = auth()->user()->isOwner() && $portalOwner?->approval_status === 'approved';
    $portalSection = request('section', $portalApproved ? 'overview' : 'account');
    $capabilities = $portalApproved ? $portalOwner->portalCapabilities() : [];
    $workspace = $portalApproved ? \App\Support\OwnerWorkspace::current($portalOwner) : null;
    if ($workspace) $capabilities = array_replace($capabilities, ['hotels'=>$workspace['type']==='hotel','restaurants'=>$workspace['type']==='restaurant','companies'=>false,'programs'=>false,'flights'=>false,'guide'=>false]);
    $guideOnly = $portalApproved && $capabilities['guide'] && !$capabilities['hotels'] && !$capabilities['restaurants'] && !$capabilities['companies'];
    $nav = [];
    if ($portalApproved) {
        $nav = ['overview'=>['Overview','▤'], 'facilities'=>['My establishments','⌂'], 'add'=>['Add establishment','＋'], 'bookings'=>['Bookings','▦'], 'finances'=>['Financial reports','◫']];
        if ($portalOwner->isAirlineOnly() || $portalOwner->isTourismOnly()) unset($nav['facilities'], $nav['add']);
        if ($guideOnly) $nav = ['overview'=>['Overview','▤'], 'finances'=>['Earnings','◫']];
    } else {
        $nav = ['account'=>['Account','◉'], 'facilities'=>['Establishment applications','▤']];
        if ($portalOwner?->approval_status === 'rejected') $nav['add'] = ['Add establishment','＋'];
    }
    $profileName = auth()->user()->name;
@endphp
<div class="partner-shell">
<button type="button" class="partner-overlay" data-partner-close aria-label="{{ __('Menu') }}" hidden></button>
<aside class="partner-sidebar" id="partner-menu">
    <a class="partner-brand" href="{{ route('owner.dashboard') }}"><span class="partner-wordmark">{{ __('visit') }} <b>{{ __('JORDAN') }}</b></span><small>{{ __('Partner portal') }}</small></a>
    <nav aria-label="{{ __('Partner portal') }}">
        @foreach($nav as $id=>[$label,$symbol])
            <a href="{{ route('owner.dashboard',['section'=>$id]) }}" @class(['active'=>request()->routeIs('owner.dashboard') && $portalSection === $id])><span aria-hidden="true">{{ $symbol }}</span><span class="partner-nav-text">{{ __($label) }}</span></a>
        @endforeach
        @if($portalApproved)
        <div class="partner-nav-heading">{{ __('Manage your business') }}</div>
        @if($capabilities['hotels'])<a href="{{ route('owner.hotels') }}" @class(['active'=>request()->routeIs('owner.hotels')])><span aria-hidden="true">⌂</span><span class="partner-nav-text">{{ __('My hotels') }}</span></a>@endif
        @if($capabilities['restaurants'])<a href="{{ route('owner.dashboard',['section'=>'restaurants']) }}" @class(['active'=>$portalSection==='restaurants'])><span aria-hidden="true">≡</span><span class="partner-nav-text">{{ __('My restaurants') }}</span></a>@endif
        @if($capabilities['companies'] && (!$capabilities['programs'] || $capabilities['flights']))<a href="{{ route('owner.dashboard',['section'=>'companies']) }}" @class(['active'=>$portalSection==='companies'])><span aria-hidden="true">▥</span><span class="partner-nav-text">{{ __($portalOwner->isAirlineOnly() ? 'Company profile' : 'Companies') }}</span></a>@endif
        @if($capabilities['programs'])<a href="{{ route('programs.manage') }}" @class(['active'=>request()->routeIs('programs.manage')])><span aria-hidden="true">▦</span><span class="partner-nav-text">{{ __('Tourism company') }}</span></a>@endif
        @if($capabilities['flights'])<a href="{{ route('owner.dashboard',['section'=>'flights']) }}" @class(['active'=>$portalSection==='flights'])><span aria-hidden="true">✈</span><span class="partner-nav-text">{{ __('Flights') }}</span></a>@endif
        @if($capabilities['guide'])
        <a href="{{ route('guides.dashboard') }}" @class(['active'=>request()->routeIs('guides.dashboard')])><span aria-hidden="true">◎</span><span class="partner-nav-text">{{ __('Guide profile') }}</span></a>
        @endif
        <a href="{{ route('owner.ai.index') }}" @class(['active'=>request()->routeIs('owner.ai.index')])><span aria-hidden="true">◇</span><span class="partner-nav-text">{{ __('AI assistant') }}</span></a>
        @if($capabilities['studio'])<a href="{{ route('owner.site-studio.index') }}" @class(['active'=>request()->routeIs('owner.site-studio.index')])><span aria-hidden="true">▧</span><span class="partner-nav-text">{{ __('Website Studio') }}</span></a>@endif
        @endif

        <a href="{{ url('/') }}"><span aria-hidden="true">↗</span><span class="partner-nav-text">{{ __('View public website') }}</span></a>
    </nav>
    <div class="partner-sidebar-profile"><span class="partner-avatar">@if(is_string($portalAvatar) && str_starts_with($portalAvatar,'owner-avatars/'))<img src="{{ asset('storage/'.$portalAvatar) }}" alt="">@endif<span>{{ mb_substr($profileName,0,1) }}</span></span><div><strong>{{ $profileName }}</strong><small>{{ __($guideOnly ? 'Tour guide' : 'Business owner') }}</small></div></div>
    <form method="POST" action="{{ route('logout') }}" class="partner-logout">@csrf<button type="submit">{{ __('Logout') }} ↗</button></form>
</aside>
<div class="partner-main">
    <header class="partner-topbar"><button type="button" class="partner-menu-toggle" aria-controls="partner-menu" aria-expanded="true" aria-label="{{ __('Menu') }}" data-partner-toggle><span aria-hidden="true" class="partner-toggle-arrow" dir="ltr">{{ app()->getLocale() === 'ar' ? '›' : '‹' }}</span></button><a href="{{ route('owner.dashboard') }}">{{ __('Partner portal') }}</a><div class="partner-top-actions">@if($portalApproved && ($choices = \App\Support\OwnerWorkspace::options($portalOwner)))<form method="POST" action="{{ route('owner.workspace') }}">@csrf<select name="workspace" aria-label="{{ __('My establishments') }}" onchange="this.form.requestSubmit()"><option value="" disabled @selected(!$workspace && !session('owner_workspace.'.$portalOwner->id))>{{ __('My establishments') }}</option>@foreach($choices as $key=>$choice)<option value="{{ $key }}" @selected($workspace && $workspace['type'].':'.$workspace['id']===$key)>{{ $choice['name'] }}</option>@endforeach @if($portalOwner->portalCapabilities()['companies'] || $portalOwner->portalCapabilities()['guide'])<option value="other" @selected(session('owner_workspace.'.$portalOwner->id)==='other')>{{ __('Other activities') }}</option>@endif</select><noscript><button>{{ __('Apply') }}</button></noscript></form>@endif@include('public.partials.language-switcher')<span class="partner-top-date">{{ now('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y') }}</span><details class="partner-notification-menu"><summary class="partner-bell" aria-label="{{ __('Notifications') }}">🔔 @php($unread = \Illuminate\Support\Facades\DB::table('visit_notifications')->where('user_id',auth()->id())->whereNull('read_at')->count()) @if($unread)<b>{{ $unread }}</b>@endif</summary><div class="partner-notification-pop"><h3>{{ __('Notifications') }}</h3><form method="POST" action="{{ route('visit.notifications.read') }}">@csrf<button class="partner-primary">{{ __('Mark all read') }}</button></form>@forelse(\Illuminate\Support\Facades\DB::table('visit_notifications')->where('user_id',auth()->id())->latest('id')->limit(20)->get() as $notice)<article><strong>{{ __($notice->read_at ? 'Read' : 'New') }}</strong><p>{{ $notice->message }}</p><small>{{ $notice->created_at }}</small>@if($notice->invoice_booking_id)<p><a href="{{ route('bookings.invoice',$notice->invoice_booking_id) }}">{{ __('Download PDF invoice') }}</a></p>@endif</article>@empty<p>{{ __('No notifications yet.') }}</p>@endforelse</div></details><details class="partner-account-menu"><summary class="partner-avatar">@if(is_string($portalAvatar) && str_starts_with($portalAvatar,'owner-avatars/'))<img src="{{ asset('storage/'.$portalAvatar) }}" alt="">@endif<span>{{ mb_substr($profileName,0,1) }}</span></summary><div><a href="{{ route('owner.dashboard',['section'=>'account']) }}">{{ __('Account') }}</a><form method="POST" action="{{ route('logout') }}">@csrf<button>{{ __('Logout') }}</button></form></div></details></div></header>
    <main class="partner-content">@yield('content')</main>
</div>
</div>
<script defer src="{{ asset('js/owner-portal.js') }}?v=19m5f"></script>
@stack('scripts')
</body></html>
