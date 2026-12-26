<!DOCTYPE html>
<html data-vj-fallback-image="{{ \App\Support\SiteImage::url('images/petra.webp') }}" lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale()==='ar'?'rtl':'ltr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#171717">
<title>@yield('title', 'Visit Jordan')</title>
<link rel="stylesheet" href="{{ asset('css/landing.css') }}">
<link rel="stylesheet" href="{{ asset('css/landing-patch.css') }}">
@yield('page_head')
<link rel="stylesheet" href="{{ asset('css/public-site.css') }}">
<script defer src="{{ asset('js/public-site.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/localization.css') }}">
@include('public.partials.site-image-assets')
</head>
<body>
@include('public.partials.header')
@yield('content')
@include('public.partials.travel-info')
@include('public.partials.footer')
<a href="{{ route('ai.chat') }}" style="position:fixed;bottom:24px;inset-inline-end:24px;z-index:1000;background:#176b52;color:white;padding:12px 18px;border-radius:24px;text-decoration:none">Visit Jordan AI</a>
@stack('scripts')
</body>
</html>