@extends('admin.layout', ['section' => 'dashboard'])
@section('content')
<section class="welcome-banner"><div><span class="eyebrow">VISIT JORDAN / ADMINISTRATION</span><h1>Welcome back, {{ auth()->user()->first_name }}</h1><p>Manage destinations, experiences and travel services across Jordan.</p></div></section>
<p><a href="{{ route('programs.manage') }}">Manage program itineraries and fixed departures →</a></p>
<p><a href="{{ route('guides.admin') }}">Guide verification and demo requests →</a></p>
<p><a href="{{ route('translations.index') }}">Manage translations →</a></p>
<div id="notice" role="status"></div>
<div id="dashboard-content" aria-live="polite"><p>Loading statistics…</p></div>
@endsection
