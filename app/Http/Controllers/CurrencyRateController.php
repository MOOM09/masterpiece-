<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class CurrencyRateController extends Controller
{
    public function __invoke(string $resource): JsonResponse
    {
        abort_unless(in_array($resource, ['rates', 'codes'], true), 404);
        $key = config('visit_jordan.currency_key');
        if (! is_string($key) || ! preg_match('/^[A-Za-z0-9_-]{8,128}$/', $key)) {
            return response()->json(['result' => 'error', 'message' => 'Exchange rate service is not configured.'], 503);
        }
        try {
            $data = Cache::remember('vj.currency.v1.'.$resource, $resource === 'codes' ? 86400 : 3600, function () use ($resource, $key) {
                $endpoint = $resource === 'codes' ? 'codes' : 'latest/JOD';
                $response = Http::acceptJson()->connectTimeout(3)->timeout(8)
                    ->get('https://v6.exchangerate-api.com/v6/'.rawurlencode($key).'/'.$endpoint);
                $data = $response->json();
                if (! $response->successful() || ! is_array($data) || ($data['result'] ?? null) !== 'success') {
                    throw new RuntimeException('Currency service unavailable');
                }
                if ($resource === 'codes' && is_array($data['supported_codes'] ?? null)) {
                    return ['result' => 'success', 'supported_codes' => $data['supported_codes']];
                }
                if ($resource === 'rates' && is_array($data['conversion_rates'] ?? null) && ($data['conversion_rates']['JOD'] ?? null) == 1) {
                    return [
                        'result' => 'success', 'base_code' => 'JOD', 'conversion_rates' => $data['conversion_rates'],
                        'time_last_update_utc' => $data['time_last_update_utc'] ?? null,
                        'time_next_update_utc' => $data['time_next_update_utc'] ?? null,
                    ];
                }
                throw new RuntimeException('Invalid currency response');
            });

            return response()->json($data);
        } catch (Throwable $e) {
            // Do not expose or log the provider URL, which contains the secret.
            return response()->json(['result' => 'error', 'message' => 'Exchange rates are temporarily unavailable.'], 503);
        }
    }
}
