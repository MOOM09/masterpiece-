# Visit Jordan 🇯🇴

Visit Jordan is a tourism platform designed to help local and international tourists discover Jordan, explore its destinations, and plan their travel experiences.

Developed as a Masterpiece project at Orange Coding Academy.

## Project Status

**Phase 1 — Admin Dashboard: Completed**

The project is currently under active development.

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

Install dependencies:

```bash
composer install
npm install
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

| Test Suite | Passed | Failed |
|---|---:|---:|
| PHPUnit | 108 | 0 |
| Playwright | 24 | 0 |
| Total | 132 | 0 |

PHPUnit assertions: 287

### Backend Tests

Create a separate MySQL database named `visit_jordan_testing`.

Configure `.env.testing` to use this database before running tests.

```bash
php artisan test
```

Never run database-refreshing tests against the development or production database.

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

- Public tourism website.
- Tourist and business owner dashboards.
- Email and phone OTP verification.
- Hotel, restaurant, and flight booking integrations.
- Stripe payment integration.
- Live currency conversion.
- AI-powered landmark recognition.
- AI virtual tour guide.
- AI trip planner and budget estimator.
- Favorites and saved itineraries.
- Multilingual user interface.

## Developer

Mohammad Altarifi

Full Stack Developer

Orange Coding Academy — Masterpiece Project
