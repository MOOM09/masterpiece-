# Visit Jordan 🇯🇴

Visit Jordan is a tourism platform designed to help local and international tourists discover Jordan, explore its destinations, and plan their travel experiences.

Developed as a Masterpiece project at Orange Coding Academy.

## Project Status

**Admin dashboard, dynamic public website, and booking workflows implemented.**

The project is under active development. External provider integrations require appropriate configuration and verification.

For the first cleanup pass and how to use the source-only archive, see [Phase 1 cleanup](docs/PHASE_1_CLEANUP.md). The archive excludes the public assets by design; keep your existing public directory unchanged.

For the next source cleanup and safe handling of generated files, see [Phase 6 cleanup](docs/PHASE_6_CLEANUP.md).

## Implemented Features

- Responsive Admin Dashboard with 18 management sections.
- Dynamic dashboard statistics and recent activities.
- RESTful API architecture.
- CRUD operations for tourism-related resources.
- Search, filtering, and pagination.
- Admin authentication and authorization.
- Owner and establishment approval management.
- Booking and payment record management.
- User account management.
- Review moderation.
- Multilingual database structure (English, Arabic, French).
- Server-side validation and error handling.

## Technology Stack

| Technology | Purpose |
|---|---|
| Laravel 12 | Backend Framework |
| PHP 8.5 | Backend Language |
| MySQL / MariaDB | Database |
| Blade | Template Engine |
| Tailwind CSS | Styling |
| JavaScript | Frontend Logic |
| Axios | API Integration |
| Laravel Breeze | Web Authentication |
| Laravel Sanctum | API Authentication |
| Eloquent ORM | Database Management |
| Vite | Asset Bundling |
| PHPUnit | Automated Backend Testing |
| Playwright | End-to-End Browser Testing |

## Admin Dashboard Modules

1. Governorates
2. Place Categories
3. Places
4. Cuisine
5. Traditions
6. Events
7. Event Categories
8. Hotels
9. Restaurants
10. Companies
11. Tour Guides
12. Tourism Programs
13. Program Activities
14. Users
15. Owner Requests
16. Bookings
17. Payments
18. Reviews

## Installation

Install dependencies from the lockfiles (PHP 8.4.1+ is required by the current Composer lockfile; PHP 8.5 is suitable):

```bash
composer install
npm ci
```

Create a local environment file from `.env.example`:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Create a MySQL database named `visit_jordan` and configure the database credentials in `.env`.

Configure local administrator credentials:

```dotenv
ADMIN_EMAIL=
ADMIN_PASSWORD=
ADMIN_PHONE=
```

Run migrations and seeders:

```bash
php artisan migrate
php artisan db:seed
php artisan db:seed --class=AdminSeeder
```

Build frontend assets:

```bash
npm run build
```

Start the application:

```bash
php artisan serve
```

Access the Admin Dashboard:

http://127.0.0.1:8000/dashboard

## Automated Testing

Latest recorded backend results and historical browser results (browser tests have not been rerun during this optimization pass):

| Test Suite | Passed | Failed |
|---|---:|---:|
| PHPUnit | 165 | 0 |
| Playwright | 24 | 0 |

PHPUnit assertions: 590

### Backend Tests

Create a separate MySQL database named `visit_jordan_testing`.

Copy `.env.testing.example` to `.env.testing`, set the local testing database credentials, and generate a testing-only application key with `php artisan key:generate --env=testing`. The template is intentionally free of credentials.

```bash
php artisan config:clear
php artisan route:clear
php artisan event:clear
php artisan test
```

Never run database-refreshing tests against the development or production database. Keep local configuration uncached when running tests; the test bootstrap rejects unsafe environments. Avoid clearing the application cache unnecessarily, because it contains temporary offers and translation budget counters.

### Browser Tests

After PHPUnit finishes, prepare the testing database using the seeders.

Configure the testing administrator credentials to match the browser test fixtures.

Set the testing application URL and Sanctum stateful domain to `127.0.0.1:8001`, and use file-based sessions.

```bash
php artisan db:seed --env=testing
php artisan db:seed --class=AdminSeeder --env=testing
npx playwright install chromium
php artisan serve --env=testing --port=8001
```

In a separate terminal:

```bash
npx playwright test
```

## Security

- Role-based access control.
- Protected administrative routes.
- Laravel Sanctum authentication.
- CSRF protection.
- Password hashing.
- Request validation.
- Environment-based administrator credentials.
- Isolated testing database.

## Future Roadmap

- Further verification and refinement of existing booking, payment, localization and provider integrations.
- AI-powered landmark recognition.
- AI virtual tour guide.
- AI trip planner and budget estimator.
- Favorites and saved itineraries.
- Multilingual user interface.

## Developer

Mohammad Altarifi

Full Stack Developer

Orange Coding Academy — Masterpiece Project


## Dynamic public content

Public listings are read from MySQL on each request using Laravel controllers and Blade. Changes in Admin CRUD appear on the next page load. Inactive rows and unapproved providers are excluded. Public details never expose admin-only data. Events and guides no longer use fictional or hardcoded listing data. Booking, flight search and payment workflows are implemented separately from the public content importer.

Optional one-time import: after backing up the database, run `php artisan db:seed --class=GovernorateSeeder`, `php artisan db:seed --class=CategorySeeder`, then `php artisan db:seed --class=OriginalContentSeeder`. This copies source content into MySQL, skips existing named records, and fills missing governorate descriptions/images. Category assignments are suggested from the original descriptions. Event and company imports are drafts (inactive; companies pending approval). Verify dates, sources, pricing, availability and provider ownership before publication. No fictional guide accounts are imported. Do not run the importer repeatedly after deleting records: it can recreate missing content. Never run migrate:fresh against your development database.

Run tests only with the isolated visit_jordan_testing database. Public pages use server-rendered GET filters; admin Axios integration remains unchanged. External booking/payment and owner workflows have separate implementations; production provider readiness and localization coverage require further verification.

The original content importer skips events with missing or invalid required start dates (including Wadi Rum Desert Runners). Add those manually when their dates are confirmed. Empty optional end dates are saved as NULL; no dates are invented.


## Admin image uploads

Run `php artisan storage:link` once after checkout. Add/Edit forms for governorates, places, foods, traditions, events, hotels, restaurants, companies, tour guides and tourism programs include Upload Images, drag and drop, previews, Remove, and optional existing image paths. Images are uploaded only on Save changes. The existing CRUD endpoints accept multipart data with a JSON `record` (including an explicit `images` array of retained paths) and `image_files[]`; updates use POST with `_method=PUT`. Standard JSON CRUD remains supported. Files are stored under `storage/app/public/uploads` with generated names; database paths use `/storage/uploads/...`. JPG/PNG/WebP only, up to 2 MiB each and 6 MiB of new files per save, 20 images per record. Ensure PHP upload_max_filesize >= 2M, post_max_size >= 8M and max_file_uploads >= 20. The first image is the listing cover. Removing an image detaches its path on save; physical files are retained to avoid breaking shared references. Newly written files are cleaned up when a save fails. Do not commit uploaded customer images; back up storage/app/public alongside the database. Upload tests must run only against visit_jordan_testing.
