<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale()==='ar'?'rtl':'ltr' }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Visit Jordan | Admin</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<link rel="stylesheet" href="{{ asset('admin/admin.css').'?v=images-1' }}">
<link rel="stylesheet" href="{{ asset('css/localization.css') }}">@include('public.partials.site-image-assets')
<link rel="stylesheet" href="{{ asset('css/visit-identity.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-refresh.css').'?v=19n12' }}">
@yield('page_head')
</head>
@php
$sections = json_decode(file_get_contents(public_path('admin/sections.json')), true);
$groups = collect($sections)->groupBy('group', true);
$section = $section ?? 'dashboard';
@endphp
<body class="ad-shell @yield('admin_class')" data-section="{{ $section }}" data-api="{{ url('/api/admin') }}" data-config="{{ asset('admin/sections.json') }}">
<aside id="sidebar" class="sidebar" aria-label="{{ __('Admin navigation') }}">
<a href="{{ route('dashboard') }}" class="brand">{{ __("visit") }} <strong>{{ __("JORDAN") }}</strong><small>{{ __('ADMINISTRATION') }}</small></a>
<nav>
@foreach([['dashboard','Overview','▦'],['admin.ai.index','AI assistant','✧'],['admin.owner-sites.index','Website Studio','▣'],['admin.owner-applications','Establishment applications','✓']] as [$routeName,$navLabel,$navIcon])
<a class="nav-link {{ request()->routeIs($routeName) ? 'selected' : '' }}" href="{{ route($routeName) }}" @if(request()->routeIs($routeName)) aria-current="page" @endif><span aria-hidden="true" class="ad-nav-icon">{{ $navIcon }}</span>{{ __($navLabel) }}</a>
@endforeach
@foreach($groups as $group => $items)
<p class="nav-group">{{ __($group) }}</p>
@foreach($items as $key => $item)
<a class="nav-link {{ $section === $key ? 'selected' : '' }}" href="{{ route('admin.section', $key) }}" @if($section === $key) aria-current="page" @endif><span class="ad-nav-icon" aria-hidden="true">›</span>{{ __($item['label']) }}</a>
@endforeach
@endforeach
<a class="nav-link ad-website-link" href="{{ route('home') }}"><span class="ad-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M13 5h6v6m0-6-9 9M19 13v6H5V5h6"/></svg></span>{{ __('View website') }}</a>
</nav>
<div class="sidebar-footer">{{ __('Visit Jordan · Admin') }}</div>
</aside>
<div class="workspace">
<header class="topbar ad-topbar">
<div class="ad-top-start"><button type="button" id="menu-toggle" class="ad-icon-button" aria-controls="sidebar" aria-expanded="true" aria-label="{{ __('Menu') }}"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16"/></svg></button><span>{{ __('Admin panel') }} / @yield('admin_title', request()->routeIs('admin.owner-applications') ? __('Establishment applications') : (request()->routeIs('admin.site-images.index') ? __('Site images') : ($section === 'dashboard' ? __('Overview') : __($sections[$section]['label'] ?? 'Overview'))))</span></div>
<div class="ad-top-actions">
@include('public.partials.language-switcher')
<details class="ad-account-menu"><summary><span class="ad-account-avatar">{{ app()->getLocale() === 'ar' ? 'أ' : 'A' }}</span><span class="ad-account-name">{{ __('Admin') }}<small>{{ __('Administrator') }}</small></span></summary>
<div class="ad-account-popup"><form action="{{ route('admin.logout') }}" method="POST">@csrf<button type="submit">{{ __('Log out') }}</button></form></div></details>
</div></header>
<main class="content">@yield('content')</main>
<footer class="footer">© {{ date('Y') }} {{ __("Visit Jordan") }}</footer>
</div>
@if(request()->routeIs('admin.owner-applications'))
<script defer src="{{ asset('js/owner-application-admin.js') }}"></script>
@elseif($section !== 'dashboard')
<script defer src="{{ asset('admin/admin.js').'?v=images-1' }}"></script>
@endif
<script defer src="{{ asset('js/admin-refresh.js') }}"></script>
</body></html>
