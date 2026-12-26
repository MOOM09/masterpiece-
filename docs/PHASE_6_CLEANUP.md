# Phase 6 — Blade and controller cleanup

This patch is based on the source archive after image-management and performance patches 01–05. It does not modify the database, public assets, route definitions, installed dependencies, or tests.

## Source changes

- Removed the unused default Laravel welcome view; the home route uses the project's home view.
- Removed the obsolete guide-list/detail views and their obsolete controller actions/helper. The existing guide URLs use GuideController and the current guide-list/guide-detail views, which remain unchanged.
- Reused PublicContent for approval/visibility conditions, place queries, multilingual search, and external URL validation in PublicCatalogController. Kept distinct image-path and translation fallback behavior unchanged.

## Local files

The following are not application source. Keep backups outside the Laravel project if required, and do not commit generated files.

| Path | Action |
| --- | --- |
| app/Http/Http.zip | Move the old backup archive outside the project. |
| it Jordan Admin Dashboard with RESTful API and automated testing… | Move the stray terminal output outside the project. |
| node_modules/ and vendor/ | Keep for local development; exclude from source archives and recreate from lockfiles if needed. |
| playwright-report/, test-results/, .phpunit.result.cache | Generated reports/cache; exclude from source archives. |
| bootstrap/cache/, storage/framework/, storage/logs/ | Generated runtime files; retain directories and ignore placeholders. |
| .env, .env.testing | Keep locally, never share credentials. |
| public/, storage/app/, database/ | Keep assets, uploads, migrations and local data intact. |

## Validation

After checking and applying the patch, run:

```powershell
php artisan optimize:clear
php artisan route:list
php artisan test
```

Use the existing isolated testing database for tests. Confirm the previous 161-test baseline passes, then open the home page, guide list and guide details, a public catalog page, and test a catalog search.

Static inspection confirmed that the removed views/actions have no references in the remaining supplied application, routes or tests. The PHP/Composer runtime, vendor dependencies, public assets and MySQL environment were unavailable during patch preparation; runtime and browser tests must be run locally.
