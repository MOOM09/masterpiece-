@props(['type', 'errorBag' => null])

@if($type === 'error' && $errorBag?->any())
    <p class="vj-hotel-alert">{{ $errorBag->first() }}</p>
@elseif($type === 'status' && session('status'))
    <p class="vj-hotel-alert">{{ session('status') }}</p>
@endif
