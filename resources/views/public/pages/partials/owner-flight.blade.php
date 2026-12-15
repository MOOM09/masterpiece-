<div class="vj-hotel-fields">
<label>Airline<select name="company_id" required>@foreach($companies->where('type','airline')->where('approval_status','approved')->where('is_active',true) as $c)<option value="{{ $c->id }}" @selected($f?->company_id==$c->id)>{{ \App\Support\PublicContent::text($c->name) }}</option>@endforeach</select></label>
<label>Flight number<input name="flight_number" required maxlength="20" value="{{ $f?->flight_number }}"></label>
<label>Origin IATA<input name="origin" required pattern="[A-Z]{3}" maxlength="3" placeholder="AMM" value="{{ $f?->origin }}"></label>
<label>Destination IATA<input name="destination" required pattern="[A-Z]{3}" maxlength="3" placeholder="AQJ" value="{{ $f?->destination }}"></label>
<label>Departure (Jordan time)<input type="datetime-local" name="starts_at" required value="{{ $f?->starts_at?->timezone('Asia/Amman')->format('Y-m-d\TH:i') }}"></label>
<label>Arrival (Jordan time)<input type="datetime-local" name="ends_at" required value="{{ $f?->ends_at?->timezone('Asia/Amman')->format('Y-m-d\TH:i') }}"></label>
<label>Seat capacity<input name="capacity" type="number" min="1" max="1000" required value="{{ $f?->capacity??50 }}"></label>
<label>Fare per person (JOD)<input name="price_per_person" type="number" min="1" max="10000" step="0.01" required value="{{ $f?->price_per_person??50 }}"></label>
<label>Visibility<select name="is_active"><option value="1" @selected(!$f||$f->is_active)>Open</option><option value="0" @selected($f&&!$f->is_active)>Closed</option></select></label>
<button class="vj-hotel-btn">Save flight</button></div>