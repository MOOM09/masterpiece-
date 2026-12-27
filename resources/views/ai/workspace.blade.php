<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $heading }} · {{ __('Visit Jordan') }}</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/landing-patch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/public-site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/localization.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visit-identity.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visit-design.css') }}">
    <script defer src="{{ asset('js/public-site.js') }}"></script>
    <script defer src="{{ asset('js/visit-design.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/chat-workspace.css') }}?v=19m5e">
    <script defer src="{{ asset('js/chat-workspace.js') }}?v=19m5e"></script>
</head>
<body class="vj-public vj-chat-body">
@include('public.partials.header')
@include('ai.workspace-content')
</body>
</html>
