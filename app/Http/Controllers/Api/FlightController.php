<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DuffelService;
use App\Models\LocalFlight;
use App\Support\PublicContent;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    public function search(Request $request, DuffelService $duffel): JsonResponse
    {
        $direction = $request->input('direction', 'inbound');
        $jordan = 'in:AMM,ADJ,AQJ';
        $iata = 'regex:/^[A-Z]{3}$/';
        $input = $request->validate([
            'direction' => ['sometimes', 'in:inbound,outbound'],
            'trip_type' => ['required', 'in:one_way,round_trip'],
            'origin' => ['required', 'string', $iata, 'different:destination', ...($direction === 'outbound' ? [$jordan] : [])],
            'destination' => ['required', 'string', $iata, ...($direction === 'outbound' ? [] : [$jordan])],
            'departure_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'return_date' => ['exclude_unless:trip_type,round_trip', 'required', 'date_format:Y-m-d', 'after_or_equal:departure_date'],
            'adults' => ['required', 'integer', 'min:1', 'max:9'],
            'cabin_class' => ['required', 'in:economy,premium_economy,business,first'],
        ]);

        if (! $request->boolean('include_local')) {
            return response()->json(['data' => $duffel->search($input), 'test_mode' => true]);
        }

        $local = [];
        if ($input['trip_type'] === 'one_way' && $input['cabin_class'] === 'economy') {
            $day = Carbon::parse($input['departure_date'], 'Asia/Amman')->startOfDay();
            $local = LocalFlight::published()->with('company')
                ->where('origin', $input['origin'])->where('destination', $input['destination'])
                ->where('starts_at', '>', now()->addHours(2))
                ->where('starts_at', '>=', $day->copy()->setTimezone(config('app.timezone')))
                ->where('starts_at', '<', $day->copy()->addDay()->setTimezone(config('app.timezone')))
                ->whereRaw('capacity - COALESCE((SELECT SUM(party_size) FROM bookings WHERE bookings.local_flight_id = local_flights.id AND bookings.status IN (?, ?, ?)), 0) >= ?', ['pending', 'confirmed', 'completed', $input['adults']])
                ->orderBy('starts_at')->limit(100)->get()->map(function ($flight) use ($input) {
                    $minutes = max(0, (int) $flight->starts_at->diffInMinutes($flight->ends_at));
                    $duration = 'PT'.intdiv($minutes, 60).'H'.($minutes % 60).'M';
                    $airline = PublicContent::text($flight->company->name);
                    return [
                        'id' => 'local-'.$flight->id, 'source' => 'local', 'airline' => $airline,
                        'total_amount' => number_format((float) $flight->price_per_person * $input['adults'], 3, '.', ''),
                        'total_currency' => 'JOD', 'passenger_count' => (int) $input['adults'],
                        'conditions' => ['refund_allowed' => null, 'change_allowed' => null],
                        'booking_url' => route('local-flights.index', ['origin' => $flight->origin, 'destination' => $flight->destination, 'date' => $input['departure_date'], 'adults' => $input['adults'], 'flight' => $flight->id]),
                        'slices' => [['origin' => $flight->origin, 'destination' => $flight->destination, 'duration' => $duration,
                            'segments' => [['origin' => $flight->origin, 'destination' => $flight->destination,
                                'departing_at' => $flight->starts_at->timezone('Asia/Amman')->format('Y-m-d\TH:i:s'),
                                'arriving_at' => $flight->ends_at->timezone('Asia/Amman')->format('Y-m-d\TH:i:s'),
                                'carrier' => $airline, 'flight_number' => $flight->flight_number, 'technical_stops' => 0]]]],
                    ];
                })->all();
        }
        $unavailable = false;
        try {
            $remote = $duffel->search($input);
        } catch (HttpException $e) {
            if ($e->getStatusCode() < 500 || ! $local) {
                throw $e;
            }
            $remote = [];
            $unavailable = true;
        }
        return response()->json(['data' => array_merge($local, $remote), 'test_mode' => true, 'provider_unavailable' => $unavailable]);
    }

    public function show(string $id, DuffelService $duffel): JsonResponse
    {
        return response()->json(['data' => $duffel->offer($id), 'test_mode' => true]);
    }
}
