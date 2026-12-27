@extends('public.layout')
@section('title', __('Guide verification').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'guides']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __('VISIT JORDAN · TOUR GUIDES') }}</x-slot>
    {{ __('Guide verification') }}
    <x-slot name="description">{{ __('Review private professional licenses and handle educational demo requests.') }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />

<section class="vj-hotel-panel"><h2>{{ __('Applications') }}</h2><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>{{ __('Guide') }}</th><th>{{ __('Qualification') }}</th><th>{{ __('License') }}</th><th>{{ __('Status') }}</th><th>{{ __('Review') }}</th></tr></thead><tbody>@forelse($guides as $g)<tr><td>{{ $g->first_name }} {{ $g->last_name }}<br>{{ $g->owner?->user?->email }}</td><td>{{ \App\Support\PublicContent::text($g->qualification) }}</td><td>@if($g->demo_key) {{ __('Demo only') }} @elseif($g->license_path){{ $g->license_number }} <a href="{{ route('guides.license',$g->id) }}">{{ __('Download private file') }}</a>@else {{ __('Missing') }} @endif</td><td>{{ __($g->approval_status) }}</td><td>@if(!$g->demo_key && $g->license_path)<form method="POST" action="{{ route('guides.approve',$g->id) }}">@csrf<button class="vj-hotel-btn" name="decision" value="approved">{{ __('Approve license') }}</button> <button class="vj-hotel-link" name="decision" value="rejected">{{ __('Reject') }}</button></form>@endif</td></tr>@empty<tr><td colspan="5">{{ __('No guide applications.') }}</td></tr>@endforelse</tbody></table></div>
<x-public.service-pagination :paginator="$guides" /></section><section class="vj-hotel-panel"><h2>{{ __('Demo guide requests') }}</h2><p>{{ __('Administrators can simulate decisions for the fictional seeded guides only.') }}</p><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>{{ __('Guide / reference') }}</th><th>{{ __('Start (Jordan)') }}</th><th>{{ __('Group') }}</th><th>{{ __('Total') }}</th><th>{{ __('Request / booking') }}</th><th>{{ __('Decision') }}</th></tr></thead><tbody>@forelse($bookings as $b)<tr><td>{{ $b->booking_details['guide_name']??'Guide' }} #{{ $b->id }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }} · {{ $b->booking_details['hours']??'' }} {{ __('hours') }}<br>{{ $b->booking_details['language']??'' }}<br>{{ $b->notes }}</td><td>{{ $b->party_size }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ $b->guide_request_status }} / {{ __($b->status) }}</td><td>@if($b->status==='pending' && $b->guide_request_status==='requested')<form method="POST" action="{{ route('guides.decision',$b->id) }}">@csrf<button class="vj-hotel-btn" name="decision" value="approved">{{ __('Approve') }}</button> <button class="vj-hotel-link" name="decision" value="rejected">{{ __('Reject') }}</button></form>@endif</td></tr>@empty<tr><td colspan="6">{{ __('No requests.') }}</td></tr>@endforelse</tbody></table></div></section>
</div></main>
@endsection
