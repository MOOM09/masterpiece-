<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale()==='ar'?'rtl':'ltr' }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Visit Jordan | Admin</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<link rel="stylesheet" href="{{ asset('admin/admin.css').'?v=images-1' }}">
<link rel="stylesheet" href="{{ asset('css/localization.css') }}">@include('public.partials.site-image-assets')
</head>
@php
$sections = json_decode(file_get_contents(public_path('admin/sections.json')), true);
$groups = collect($sections)->groupBy('group', true);
$section = $section ?? 'dashboard';
@endphp
<body data-section="{{ $section }}" data-api="{{ url('/api/admin') }}" data-config="{{ asset('admin/sections.json') }}">
<aside id="sidebar" class="sidebar" aria-label="Admin navigation">
<a href="{{ route('dashboard') }}" class="brand">visit <strong>JORDAN</strong><small>ADMINISTRATION</small></a>
<nav><a class="nav-link {{ $section === 'dashboard' ? 'selected' : '' }}" href="{{ route('dashboard') }}">Overview</a>
<a class="nav-link" href="{{ route('admin.site-images.index') }}">Site images</a>
@foreach($groups as $group => $items)
<p class="nav-group">{{ $group }}</p>
@foreach($items as $key => $item)
<a class="nav-link {{ $section === $key ? 'selected' : '' }}" href="{{ route('admin.section', $key) }}" @if($section === $key) aria-current="page" @endif>{{ $item['label'] }}</a>
@endforeach
@endforeach
</nav>
<div class="sidebar-footer">Visit Jordan · Admin</div>
</aside>
<div class="workspace">
<header class="topbar"><div class="topbar-left"><button type="button" id="menu-toggle" class="secondary" aria-controls="sidebar" aria-expanded="false">☰ <span class="sr-only">Menu</span></button><span>Admin panel / {{ $section === 'dashboard' ? 'Overview' : $sections[$section]['label'] }}</span></div><div class="account">@include('public.partials.language-switcher')<span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}<small>Administrator</small></span><form action="{{ route('admin.logout') }}" method="POST">@csrf<button class="secondary" type="submit">Log out</button></form></div></header>
<main class="content">@yield('content')</main>
<footer class="footer">© {{ date('Y') }} Visit Jordan</footer>
</div>
<script defer src="{{ asset('admin/admin.js').'?v=images-1' }}"></script>
</body></html>
