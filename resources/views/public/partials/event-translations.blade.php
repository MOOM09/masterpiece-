@php
    $eventTranslations = collect(['View event details', 'Event not found', 'This event could not be found. Please return to the full event listing.', 'Choose a different event from the Jordan Events page.', 'Artist’s event page ↗', 'Official registration ↗', 'Official event information ↗', 'Please note:', 'Show :title', 'Explore :title', ':title event poster', ':title event image', 'Page :page', 'Previous page', 'Next page', 'TBD', 'Date', 'Jordan', 'to', 'DISCOVER JORDAN', 'FEATURED EVENT', 'Visit Jordan'])->mapWithKeys(fn ($key) => [$key => __($key)]);
@endphp
<script>window.vjEventTranslations = {{ \Illuminate\Support\Js::from($eventTranslations) }};</script>
