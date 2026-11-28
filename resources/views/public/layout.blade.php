<!DOCTYPE html>
<html lang="en">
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
</head>
<body>
@include('public.partials.header')
@yield('content')
@include('public.partials.footer')
@stack('scripts')
</body>
</html>