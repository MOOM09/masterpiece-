<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\HttpException;

class StripeTestCheckout
{
    public function minorUnits(string $amount, string $currency): int
    {
        $currency = strtoupper($currency);
        $zero = ['JPY', 'KRW', 'VND', 'CLP', 'XAF', 'XOF', 'XPF', 'RWF', 'UGX', 'BIF', 'DJF', 'GNF', 'KMF', 'PYG', 'VUV', 'MGA'];
        $three = ['BHD', 'JOD', 'KWD', 'OMR', 'TND'];
        $two = ['USD', 'EUR', 'GBP', 'AED', 'SAR', 'CAD', 'AUD', 'NZD', 'CHF', 'SEK', 'NOK', 'DKK', 'PLN', 'TRY', 'EGP', 'QAR', 'INR', 'CNY', 'HKD', 'SGD', 'MYR', 'THB', 'ZAR', 'MXN', 'BRL', 'ILS'];
        abort_unless(in_array($currency, array_merge($zero, $three, $two), true), 422, 'This currency is not enabled for test checkout.');
        $digits = in_array($currency, $zero, true) ? 0 : (in_array($currency, $three, true) ? 3 : 2);
        abort_unless(preg_match('/^([0-9]{1,9})(?:\.([0-9]{1,3}))?$/D', $amount, $m), 422, 'Invalid offer price.');
        $fraction = $m[2] ?? '';
        abort_unless(strlen(rtrim($fraction, '0')) <= $digits, 422, 'Unsupported price precision.');
        $units = (int) $m[1] * (10 ** $digits) + (int) str_pad(substr($fraction, 0, $digits), $digits, '0');
        abort_unless($units > 0 && $units <= 99999999 && ($digits !== 3 || $units % 10 === 0), 422, 'This price cannot be processed by Stripe test checkout.');

        return $units;
    }

    public function ensureConfigured(): string
    {
        $secret = config('services.stripe.secret');
        abort_unless(is_string($secret) && str_starts_with($secret, 'sk_test_'), 503, 'Stripe test checkout is not configured. Add a test secret key.');

        return $secret;
    }

    public function create(array $parameters, string $key): array
    {
        unset($parameters['payment_method_types']);
        $parameters['allowed_payment_method_types'] = ['card'];

        return $this->request('POST', '/v1/checkout/sessions', $parameters, $key);
    }

    public function refund(string $intent, int $units, string $key): array
    {
        abort_unless(preg_match('/^pi_[A-Za-z0-9_]+$/D', $intent) && $units > 0, 422);

        return $this->request('POST', '/v1/refunds', ['payment_intent' => $intent, 'amount' => $units], $key);
    }

    public function expire(string $session): array
    {
        abort_unless(preg_match('/^cs_test_[A-Za-z0-9_]+$/D', $session), 404);

        return $this->request('POST', '/v1/checkout/sessions/'.$session.'/expire');
    }

    public function retrieve(string $session): array
    {
        abort_unless(preg_match('/^cs_test_[A-Za-z0-9_]+$/D', $session), 404);

        return $this->request('GET', '/v1/checkout/sessions/'.$session);
    }

    // Search the entire creation window, not just the first page. Never infer
    // absence from an API failure or an incomplete response.
    public function restaurantSessions(int $bookingId, int $created, int $expires): array
    {
        $query = ['limit' => 100, 'created' => ['gte' => $created - 120, 'lte' => $expires + 120]];
        $matches = [];
        do {
            $page = $this->request('GET', '/v1/checkout/sessions', $query);
            abort_unless(($page['object'] ?? null) === 'list' && is_array($page['data'] ?? null)
                && is_bool($page['has_more'] ?? null), 503);
            foreach ($page['data'] as $session) {
                if ((string) ($session['client_reference_id'] ?? '') === (string) $bookingId
                    && data_get($session, 'metadata.visit_jordan_restaurant_test') === '1') {
                    $matches[] = $session;
                }
            }
            if ($page['has_more']) {
                $last = end($page['data']);
                abort_unless(is_string($last['id'] ?? null) && $last['id'] !== ($query['starting_after'] ?? null), 503);
                $query['starting_after'] = $last['id'];
            }
        } while ($page['has_more']);

        return $matches;
    }

    private function request(string $method, string $path, array $data = [], ?string $key = null): array
    {
        $secret = $this->ensureConfigured();
        try {
            $client = Http::baseUrl('https://api.stripe.com')->withToken($secret)->acceptJson()->asForm()->connectTimeout(8)->timeout(25);
            if ($key) {
                $client = $client->withHeaders(['Idempotency-Key' => $key]);
            }
            $response = $method === 'POST' ? $client->withBody(http_build_query($data, "", "&", PHP_QUERY_RFC3986), "application/x-www-form-urlencoded")->post($path) : $client->get($path, $data);
        } catch (ConnectionException $e) {
            throw new HttpException(503, 'Stripe is temporarily unavailable. Please try again.');
        }
        $result = $response->json();
        if (! $response->successful()) {
            // Record diagnostic codes only; never log credentials or passenger data.
            \Illuminate\Support\Facades\Log::warning('Stripe test request rejected', [
                'status' => $response->status(),
                'type' => data_get($result, 'error.type'),
                'code' => data_get($result, 'error.code'),
                'param' => data_get($result, 'error.param'),
                'request_id' => $response->header('Request-Id'),
            ]);
        }
        if ($path === '/v1/checkout/sessions' && $response->status() === 400
            && data_get($result, 'error.type') === 'invalid_request_error'
            && in_array(data_get($result, 'error.param'), ['payment_method_types', 'allowed_payment_method_types', 'line_items[0][price_data][currency]'], true)) {
            throw new StripeCheckoutRejected(503, 'Stripe rejected the checkout parameters.');
        }
        abort_unless($response->successful() && is_array($result) && (($result['livemode'] ?? null) === false || ($method === 'GET' && $path === '/v1/checkout/sessions' && ($result['object'] ?? '') === 'list') || ($path === '/v1/refunds' && ! array_key_exists('livemode', $result) && ($result['object'] ?? '') === 'refund')), 503, 'Stripe test checkout could not be completed.');

        return $result;
    }

    public function validWebhook(string $body, string $signature, bool $hotel = false, bool $program = false, bool $guide = false, bool $localFlight = false, bool $restaurant = false): bool
    {
        $secret = $localFlight ? (config('services.stripe.local_flight_webhook_secret') ?: config('services.stripe.webhook_secret')) : ($guide ? (config('services.stripe.guide_webhook_secret') ?: config('services.stripe.webhook_secret')) : ($program ? (config('services.stripe.program_webhook_secret') ?: config('services.stripe.webhook_secret')) : ($hotel ? (config('services.stripe.hotel_webhook_secret') ?: config('services.stripe.webhook_secret')) : config('services.stripe.webhook_secret'))));
        if ($restaurant) {
            $secret = config('services.stripe.restaurant_webhook_secret') ?: config('services.stripe.webhook_secret');
        }
        if (! is_string($secret) || ! str_starts_with($secret, 'whsec_')) {
            return false;
        }
        $timestamp = null;
        $signatures = [];
        foreach (explode(',', $signature) as $part) {
            [$key,$value] = array_pad(explode('=', trim($part), 2), 2, '');
            if ($key === 't' && ctype_digit($value)) {
                $timestamp = (int) $value;
            }
            if ($key === 'v1') {
                $signatures[] = $value;
            }
        }
        if (! $timestamp || abs(time() - $timestamp) > 300) {
            return false;
        }
        $expected = hash_hmac('sha256', $timestamp.'.'.$body, $secret);
        foreach ($signatures as $value) {
            if (hash_equals($expected,$value)) {
                return true;
            }
        }

        return false;
    }
}
