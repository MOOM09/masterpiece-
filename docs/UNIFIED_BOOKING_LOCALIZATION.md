# Unified booking and dynamic localization

Setup:
    git pull origin main
    php artisan migrate
    php artisan optimize:clear
    php artisan translations:backfill
    php artisan bookings:backfill-flight-dates

Reuse GEMINI_API_KEY in .env. Optional configuration:
    GEMINI_TRANSLATION_MODEL=gemini-2.5-flash-lite
    GEMINI_TRANSLATION_DAILY_LIMIT=150
    GEMINI_TRANSLATION_DAILY_CHARS=100000

Model identifier configurable; confirm it is enabled for your key. Run php artisan schedule:work in a separate terminal. The translations worker runs every minute, reads existing translations before calling Gemini, retries failures with exponential backoff, and uses local cache locks/rate limits. Daily limits are approximate application limits, not provider billing caps. To process immediately run php artisan translations:work --limit=10. Original content is saved first; translation is asynchronous. Existing complete language triplets are retained. Repeated identical source text is cached in translation_memory. Owner/admin may edit translations at /translations. Existing forms use English/source slot for original text in any language. Only public catalog fields and public review/reply text go to Gemini; do not put private data in them. License files, personal/contact/payment data and booking notes are not sent. The language selector persists preferred_language or guest session. Main navigation, key traveler interfaces and unified pages use lang/en.json, ar.json, fr.json; some legacy static paragraphs, admin JS, client-side strings and validation messages still require manual localization. No Gemini calls during page viewing.

Unified dashboard: /my/bookings; /my/favorites. Each booking retains existing service-specific checkout (shared StripeTestCheckout) and separate payment. The unified booking page links to the service-specific actions and shows payment/refund history. It also supports reviews after completed paid test bookings. Invoice: /my/bookings/{id}/invoice, private to traveler. English PDF test payment receipt, not a legal/tax invoice. Notification scheduler attaches PDF to email or includes an authenticated invoice link in SMS, according to selected channel. In-app notifications include invoice link. Existing SMTP and Twilio configuration required. A valid public APP_URL is needed for SMS links. SMS delivery may charge; Gemini calls may consume quota. No real payment or payout.

Cancellation: full test refund at least 48 hours before departure/check-in. For Hotelbeds, supplier cancellation must be confirmed; supplier fee is tracked separately (absorbed by simulated platform, not customer). Duffel is local simulation, not a ticket. New Duffel offers store timezone-aware dates when provider supplies reliable timezone; old offers with unknown timezone cannot automatically cancel, require support. Local flight/program/guide use existing verified refund workflows. Uncertain payment or supplier outcomes require manual review. Restaurant table booking remains deferred. No CSS redesign.

Tests: php artisan test --filter=UnifiedBookingLocalizationTest. Includes translation cache, manual override authorization, locale preference, invoice ownership and 48-hour boundary. Run full regression suite and actual test payment and Gemini checks locally before deployment.
