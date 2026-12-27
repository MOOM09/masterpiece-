@extends('admin.layout', ['section' => 'dashboard'])
@section('admin_title', __('AI assistant'))
@section('admin_class', 'ad-ai-page')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/chat-workspace.css') }}?v=19n10">
<script defer src="{{ asset('js/chat-workspace.js') }}?v=19n10"></script>
@endsection
@section('content')
@include('ai.workspace-content', [
    'scope' => 'admin',
    'heading' => __('Visit Jordan AI Administration Assistant'),
    'subtitle' => __('Platform analytics and business intelligence'),
    'welcome' => __('What would you like to analyze?'),
    'backUrl' => route('dashboard'), 'backLabel' => __('Admin panel'),
    'sendUrl' => route('admin.ai.send'), 'statisticsUrl' => route('admin.ai.statistics'),
    'suggestions' => [__('Platform overview'), __('Accounts and approved owners'), __('Monthly platform commissions'), __('AI websites and subscriptions')],
])

@endsection
