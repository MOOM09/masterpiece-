<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DuffelService;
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

        return response()->json(['data' => $duffel->search($input), 'test_mode' => true]);
    }

    public function show(string $id, DuffelService $duffel): JsonResponse
    {
        return response()->json(['data' => $duffel->offer($id), 'test_mode' => true]);
    }
}
