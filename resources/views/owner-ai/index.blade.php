@extends('public.partner-layout')
@section('title', __('AI Business Assistant'))
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/chat-workspace.css') }}?v=19m5e">
<script defer src="{{ asset('js/chat-workspace.js') }}?v=19m5e"></script>
@endsection
@section('content')
@include('ai.workspace-content', [
    'scope' => 'owner',
    'heading' => __('AI Business Assistant'),
    'subtitle' => $owner->business_name,
    'welcome' => __('How can I help your business?'),
    'backUrl' => route('owner.dashboard'), 'backLabel' => __('Owner Dashboard'),
    'sendUrl' => route('owner.ai.send'), 'statisticsUrl' => route('owner.ai.statistics'),
    'suggestions' => [__('Today’s bookings'), __('Monthly net revenue'), __('Compare this month with last month'), __('How can I improve my business?')],
])

@endsection
