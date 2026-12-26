# Phase 1 — source cleanup (public excluded)

This is a **source-only** copy. Keep your existing `public/`, local `.env`, MySQL database, and uploaded media in place. Back up your original project; do not replace the entire project folder with this archive. No changes were made to the GitHub repository.

## What changed

- Removed  8,935 Composer dependency files and 6,191 npm dependency files from the archive. Both lockfiles are retained.
- Removed generated runtime caches/logs, test reports, and the stray terminal diff output.
- Removed nested backup ZIPs `app/Http/Http.zip` and `app/Models.zip`; application source was retained.
- Excluded local `.env.testing` (contained a testing key and admin password) and the local SQLite database. The original archive is unchanged. The SQLite database contained migration records but no other non-empty application tables.
- Preserved the test files, including deferred tests. Added an empty-credential testing template and ignore rules.
- Split `routes/web.php` into feature route files beneath `routes/web/`: public pages, traveler/flights, hotels, programs, guides, partner/local flights, localization, and unified bookings/favorites. The main index retains the admin/auth routes. All original route definitions and include order are preserved.
- Public assets were not supplied in this archive and are intentionally untouched.

## Reinstall and verify locally

Use your existing project folder (prefer a cleanup branch), keep public assets and local configurations, and apply the cleaned project files. For source-only archives, remove obsolete files separately; copying an archive over an existing folder does not delete old files. Do not delete storage uploads or the existing database.

```bash
composer install
npm ci
php artisan optimize:clear
php artisan route:list
npm run build
php artisan storage:link
```

The Composer lockfile requires PHP 8.4.1 or later. Use your existing application key and local database configuration. Do not regenerate your existing application's key, and do not run destructive migrations against existing data.

For a new testing environment, create the separate MySQL database `visit_jordan_testing`, copy `.env.testing.example` to `.env.testing`, and fill in only testing credentials. Generate the testing-only key if missing. Run `php artisan test` and browser tests **only** with the isolated testing database and existing public files.

## Verification performed here

- Archive entry safety and checksum verification for retained source.
- All route registration statements and their order matched after expanding feature includes (112 explicit route calls in the original web routes, including loop registrations).
- Vendor, node_modules, runtime caches, and local credentials are absent from the delivery.
- PHP/Composer and the MySQL test environment were unavailable here, so Laravel, PHPUnit, and browser tests have NOT been run. Public was not supplied, so no visual or asset checks were performed.

## Next phase

Review the public images and dynamic paths, then refactor large controllers and Blade templates in smaller, testable changes. Do not move uploads or rewrite Git history without coordinating the deployment.
