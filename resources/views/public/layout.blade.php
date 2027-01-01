<!DOCTYPE html>
<html data-vj-fallback-image="{{ \App\Support\SiteImage::url('images/petra.webp') }}" lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale()==='ar'?'rtl':'ltr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#171717">
<title>@yield('title', __('Visit Jordan'))</title>
<link rel="stylesheet" href="{{ asset('css/landing.css') }}?v=26a1">
<link rel="stylesheet" href="{{ asset('css/landing-patch.css') }}">
@yield('page_head')
<link rel="stylesheet" href="{{ asset('css/public-site.css') }}">
<script defer src="{{ asset('js/public-site.js') }}?v=19n3"></script>
<link rel="stylesheet" href="{{ asset('css/localization.css') }}">
@include('public.partials.site-image-assets')
<link rel="stylesheet" href="{{ asset('css/visit-identity.css') }}?v=26a1">
<link rel="stylesheet" href="{{ asset('css/visit-design.css') }}?v=26c-space">
<link rel="stylesheet" href="{{ asset('css/visit-typography.css') }}?v=26a2">
<link rel="stylesheet" href="{{ asset('css/visit-buttons.css') }}?v=26a3">
<link rel="stylesheet" href="{{ asset('css/visit-fields.css') }}?v=26a4">
<link rel="stylesheet" href="{{ asset('css/visit-pagination.css') }}?v=26a5">
<link rel="stylesheet" href="{{ asset('css/visit-surfaces.css') }}?v=26a6">
<script defer src="{{ asset('js/visit-design.js') }}"></script>
</head>
<body class="vj-public">
@include('public.partials.header')
@yield('content')
@include('public.partials.travel-info')
@include('public.partials.footer')
@unless(request()->routeIs('ai.chat', 'public.landmark', 'public.landmark.recognize', 'owner.*', 'admin.*'))
@include('public.partials.petra-assistant')
@endunless
@stack('scripts')
</body>
</html>