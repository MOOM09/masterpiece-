@props(['styles' => ['hotel-booking'], 'versioned' => true])
@foreach($styles as $stylesheet)
<link rel="stylesheet" href="{{ asset('css/'.$stylesheet.'.css') }}{{ $versioned ? '?v=1' : '' }}">
@endforeach
