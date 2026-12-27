@php($content = \App\Support\PublicContent::class)
<a class="eventCard" href="{{ route('public.events-details', ['id'=>$event->id]) }}">
<div class="eventImage"><img src="{{ $content::image($event->images) }}" alt="" loading="lazy">
@if($event->start_date)<div class="eventDateBadge"><span>{{ $event->start_date->format('d') }}</span><small>{{ $event->start_date->locale(app()->getLocale())->translatedFormat('M') }}</small></div>@endif
</div>
<div class="eventContent"><p class="eventLocation">{{ $content::text($event->governorate?->name) }}</p>
<h3>{{ $content::text($event->name) }}</h3>
<p>{{ $content::dateRange($event) }}</p>
<p class="eventDescription">{{ \Illuminate\Support\Str::limit($content::text($event->description), 160) }}</p>
<div class="eventTags">@foreach($event->categories as $category)<span>{{ $content::text($category->name) }}</span>@endforeach</div>
</div></a>
