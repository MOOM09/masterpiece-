# Hotel bookings — educational test integration

## Local setup

- Keep the existing Hotelbeds test API key and secret in the local .env file (never commit credentials).
- HOTELBEDS_BASE_URL=https://api.test.hotelbeds.com
- STRIPE_SECRET_KEY=sk_test_...
- Run php artisan migrate then php artisan optimize:clear with MySQL running.
- Browse /plan/hotels. The first page shows approved local listings; entering dates fetches external availability.
- Supported destinations: Amman, Aqaba, Ma'an/Petra; currently one room, 1–4 adults, 1–30 nights.
- /owner/hotels allows a verified traveler to apply, an admin to approve the owner in the existing admin panel, and the approved owner to create a hotel and room types. The hotel also requires admin approval.
- /my/hotels lists bookings, payment status and cancellation actions.
- Currency budgets are filtered within the selected currency; no synthetic currency conversion. Provider net prices are demo prices, not commercial retail prices.

## Stripe test mode

Use Stripe test Checkout (4242 4242 4242 4242). The return URL re-fetches the Checkout Session server-side before booking. For reliable completion even when the traveler closes the browser, configure a signed webhook for checkout.session.completed and checkout.session.expired at /api/stripe/hotel-webhook. Set STRIPE_HOTEL_WEBHOOK_SECRET to the corresponding signing secret. A separate endpoint exists for flights; the hotel-specific key avoids conflicts. A local Stripe CLI forwarder may be used for testing. Do not switch to a live Stripe key or Hotelbeds live host.

A local inventory hold is released after an expired unpaid session is verified or an eligible confirmed booking is cancelled. Abandon unpaid checkout from My bookings expires an open session. A session that could not be created can be resumed using the same durable idempotency key; ambiguous failures require review rather than unsafe retry.

External reservations are submitted only once after verified Stripe payment. A provider timeout, unmatched price, or incomplete supplier response leaves the booking for manual review. Cancellation previews provider fees, then confirms cancellation and requests an eligible test refund; ambiguous provider outcomes and unverified refund outcomes require review. No real bookings or real charges. This is not a production payment reconciliation system.

## Tests

Run php artisan test --filter=HybridHotelTest against the existing isolated visit_jordan_testing database. HTTP provider responses are faked in feature tests. Verify real test-mode search, content, checkout, booking reference, cancellation and refund using your own credentials.
