# Tourism Programs — local educational test system

Run:
    php artisan migrate
    php artisan db:seed --class=TourismProgramDemoSeeder
    php artisan optimize:clear

The seeder inserts 30 clearly labelled fictional programs (10 per destination) and 90 future departures on first run; it does not replace existing programs or bookings.

Pages: /plan/tourism-programs, /manage/programs, /my/programs, /my/program-favorites.
Owners apply through the existing owner application, register a tourism company and obtain admin approval. Administrators approve owner-created programs through the existing admin dashboard.
Scope: Amman, Ma'an/Petra/Wadi Rum and Aqaba; fixed dates only; 1–14 days, JOD per traveler, up to 20 travelers per reservation and 100 seats per departure. Dates are entered/displayed in Jordan time. Day trips last eight hours; multi-day trips end at 17:00 on the last day. Inclusions are itinerary promises, not linked hotel or guide reservations. Active reservations block itinerary edits. Closing a departure stops new sales but does not cancel existing bookings.

Use existing STRIPE_SECRET_KEY=sk_test_... only. Set STRIPE_PROGRAM_WEBHOOK_SECRET for /api/stripe/program-webhook (checkout.session.completed and checkout.session.expired). Return URL also verifies payment. Run php artisan schedule:work in a separate terminal or configure scheduler on deployment. Reconciliation checks pending payments every ten minutes and completes ended confirmed trips. Ambiguous checkout setup without stored Stripe session requires manual review. Cancellation at least 48 hours before start initiates full test refund and releases seats on verified success. Within 48 hours online cancellation/refund is not provided. Ambiguous refunds need manual review. No real charges.

Tests: php artisan test --filter=TourismProgramsTest. Provider responses mocked; verify actual Stripe test checkout locally.
