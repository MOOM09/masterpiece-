<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $website->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/visit-identity.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site-studio-public.css') }}?v=19m6b">
<link rel="stylesheet" href="{{ asset('css/studio-ai-design.css') }}?v=22c">
</head>
<body style="margin:0">
    @include('site-studio.canvas', ['editing' => false])
</body>
</html>