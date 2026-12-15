# Tour guides — educational test integration

Setup: php artisan migrate; php artisan db:seed --class=TourGuideDemoSeeder; php artisan optimize:clear.
Run the existing Laravel scheduler (php artisan schedule:work in a separate terminal).
- /plan/tour-guides: directory, filters, profile, rates, request.
- /guide/dashboard: verified traveler submits profile, selects governorates, places, languages, specialties, uploads a PDF/JPG/PNG professional license (max 5 MB).
- /guide-verification: administrator-only review and download of the private license; administrators also simulate approval of fictional demo guide requests.
- /my/guides and /my/guide-favorites: request history, payment, refunds, reviews and saved profiles.

All 12 active governorates supported; hourly 1–8 hours or full day (8 hours), price per group, max 30 guests set by guide, JOD. Starts must be more than two hours ahead, within a year. Times are Jordan local times, stored in app timezone. Requested appointments do not reserve inventory; approval reserves time after checking overlaps. Payment is only allowed after approval and before the earlier of 24 hours or one hour before tour start; Stripe session expires in at most one hour. A scheduler releases expired unpaid holds with no checkout started, verifies known sessions, and marks ended confirmed bookings completed. Ambiguous checkout without stored session and ambiguous refunds require manual review, never blind retry/release. Full refund at least 48 hours before tour; no online cancellation/refund within 48 hours. Test mode only.

15 fictional demo guides use random inaccessible credentials and no fake licenses or real personal details. Admin approves their requests in the demo request table, then traveler pays. Real guide applications require license review. Existing guide profiles without new rates must be updated via the application before appearing in the new directory. License files are stored on a dedicated non-public disk under storage/app/guide-licenses, not in public storage. Profile edits require review again; active requests block editing. 

Stripe: reuse sk_test key. Optional STRIPE_GUIDE_WEBHOOK_SECRET for /api/stripe/guide-webhook (checkout.session.completed and checkout.session.expired). Return URL checks Stripe server-side. For local testing use test card 4242 4242 4242 4242. No real tours or charges.
