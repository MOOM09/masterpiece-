@extends('public.layout')
@section('title', 'Visit Jordan AI')
@section('content')
<main style="max-width:900px;margin:40px auto;padding:24px">
    <h1>Visit Jordan AI</h1>
    <p>Plan your trip in Arabic, English or French. Hotel offers are test data.</p>
    <form id="tourist-ai" data-send="{{ route('ai.chat.send') }}" data-clear="{{ route('ai.chat.clear') }}">
        <div style="display:flex;flex-wrap:wrap;gap:12px;margin:20px 0">
            <label>Budget (JOD)<input name="budget" type="number" min="0" max="1000000" step="0.001"></label>
            <label>Region<select name="governorate_id"><option value="">All Jordan</option>@foreach($governorates as $region)<option value="{{ $region->id }}">{{ \App\Support\PublicContent::text($region->name) }}</option>@endforeach</select></label>
            <label>Hotel city<select name="city"><option value="">No hotel search</option><option value="amman">Amman</option><option value="aqaba">Aqaba</option><option value="maan">Petra / Ma'an</option></select></label>
            <label>Check-in<input name="check_in" type="date"></label>
            <label>Check-out<input name="check_out" type="date"></label>
            <label>Adults<input name="adults" type="number" min="1" max="4" value="1"></label>
        </div>
        <div id="ai-messages" role="log" aria-live="polite" style="min-height:180px;max-height:520px;overflow:auto;white-space:pre-wrap"></div>
        <label for="ai-message">Your message / رسالتك</label>
        <textarea id="ai-message" name="message" required maxlength="2000" rows="3" style="width:100%" dir="auto"></textarea>
        <button type="submit">Send</button>
        <button type="button" id="ai-clear">Clear conversation</button>
    </form>
</main>
<script defer src="{{ asset('js/tourist-ai.js') }}"></script>
@endsection
