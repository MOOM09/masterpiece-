<?php

namespace App\Http\Controllers;

use App\Services\CurrencyRateService;
use Illuminate\Http\JsonResponse;

class CurrencyRateController extends Controller
{
    public function __invoke(string $resource, CurrencyRateService $rates): JsonResponse
    {
        $data = $rates->fetch($resource);

        return response()->json($data, $data['result'] === 'success' ? 200 : 503);
    }
}
