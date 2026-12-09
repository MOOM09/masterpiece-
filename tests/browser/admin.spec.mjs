import { test, expect } from '@playwright/test';
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';

const sections = JSON.parse(
    readFileSync('public/admin/sections.json', 'utf8')
);

const baseURL = 'http://127.0.0.1:8001';

const email = 'admin@visitjordan.com';
const password = 'Admin@12345';

test.beforeAll(() => {
    const result = execFileSync('php', [
        'artisan',
        'tinker',
        '--env=testing',
        '--execute=echo DB::connection()->getDatabaseName();'
    ], { encoding: 'utf8' });

    if (result.trim() !== 'visit_jordan_testing') {
        throw new Error('Unsafe testing database: ' + result);
    }
});

async function login(page) {
    await page.goto(baseURL + '/admin/login');

    await page.locator('#email').fill(email);
    await page.locator('#password').fill(password);

    await page.getByRole('button', {
        name: 'Log in',
        exact: true
    }).click();

    await expect(page).toHaveURL(/\/admin\/dashboard$/);

    await expect(
        page.locator('#dashboard-content .metric').first()
    ).toBeVisible();
}

async function openSection(page, section) {
    await Promise.all([
        page.waitForResponse(response =>
            new URL(response.url()).pathname ===
                '/api/admin/' + section &&
            response.request().method() === 'GET' &&
            response.status() === 200
        ),

        page.locator(
            `#sidebar a[href$="/admin/${section}"]`
        ).click()
    ]);

    await expect(page.locator('#page-title'))
        .toHaveText(sections[section].label);

    await expect(page.locator('#page-info'))
        .toContainText('Page');

    await expect(page.locator('.table-wrap table'))
        .toBeVisible();

    await expect(page.locator('#notice'))
        .not.toHaveClass(/error/);
}

test('Guest cannot access dashboard', async ({ page }) => {
    await page.goto('/dashboard');

    await expect(page).toHaveURL(/\/admin\/login$/);
});

test('Admin login and logout', async ({ page }) => {
    await login(page);

    await page.getByRole('button', {
        name: 'Log out',
        exact: true
    }).click();

    await page.goto('/dashboard');

    await expect(page).toHaveURL(/\/admin\/login$/);
});

test('Dashboard statistics load through Axios', async ({ page }) => {
    const errors = [];

    page.on('pageerror', error => {
        errors.push(error.message);
    });

    await login(page);

    await expect(page.locator('.metric').first())
        .toBeVisible();

    await expect(page.getByRole('heading', {
        name: 'Recent bookings'
    })).toBeVisible();

    await expect(page.getByRole('heading', {
        name: 'Recent users'
    })).toBeVisible();

    expect(errors).toEqual([]);
});

for (const [section, config] of Object.entries(sections)) {
    test(`Section loads: ${config.label}`, async ({ page }) => {
        const errors = [];

        page.on('pageerror', error => {
            errors.push(error.message);
        });

        await login(page);
        await openSection(page, section);

        if (config.fields) {
            await expect(page.locator('#add-record'))
                .toBeVisible();

            await page.locator('#add-record').click();

            await expect(page.locator('#record-dialog'))
                .toBeVisible();

            await expect(page.locator('.record-form'))
                .toBeVisible();

            await page.getByRole('button', {
                name: 'Cancel',
                exact: true
            }).click();

            await expect(page.locator('#record-dialog'))
                .not.toBeVisible();
        }

        expect(errors).toEqual([]);
    });
}

test('Place category full CRUD workflow', async ({ page }) => {
    await login(page);
    await openSection(page, 'place-categories');

    const slug = 'browser-test-' + Date.now();
    const name = 'Browser Test ' + slug;
    const updatedName = 'Updated ' + slug;

    const dialog = page.locator('#record-dialog');

    await page.locator('#add-record').click();

    await dialog.getByLabel('EN', {
        exact: true
    }).fill(name);

    await dialog.locator('#field-slug').fill(slug);

    await dialog.locator('#field-is_active')
        .selectOption('1');

    await dialog.getByRole('button', {
        name: 'Save changes'
    }).click();

    await expect(page.locator('#notice'))
        .toHaveText('Record saved successfully.');

    await page.locator('#search').fill(slug);

    await page.getByRole('button', {
        name: 'Apply',
        exact: true
    }).click();

    const row = page.locator('.table-wrap tbody tr')
        .filter({ hasText: slug });

    await expect(row).toContainText(name);

    // VIEW
    await row.getByRole('button', {
        name: 'View',
        exact: true
    }).click();

    await expect(dialog.locator('.detail-grid'))
        .toBeVisible();

    await page.locator('#close-dialog').click();

    // EDIT
    await row.getByRole('button', {
        name: 'Edit',
        exact: true
    }).click();

    await dialog.getByLabel('EN', {
        exact: true
    }).fill(updatedName);

    await dialog.locator('#field-is_active')
        .selectOption('0');

    await dialog.getByRole('button', {
        name: 'Save changes'
    }).click();

    await expect(row).toContainText(updatedName);
    await expect(row).toContainText('No');

    // FILTER
    await page.locator('#filter-fields select')
        .selectOption('1');

    await page.getByRole('button', {
        name: 'Apply',
        exact: true
    }).click();

    await expect(row).toHaveCount(0);

    await page.locator('#filter-fields select')
        .selectOption('0');

    await page.getByRole('button', {
        name: 'Apply',
        exact: true
    }).click();

    await expect(row).toBeVisible();

    // DELETE
    page.once('dialog', dialog => dialog.accept());

    await row.getByRole('button', {
        name: 'Delete',
        exact: true
    }).click();

    await expect(page.locator('#notice'))
        .toHaveText('Record deleted.');

    await expect(row).toHaveCount(0);
});

test('Duplicate slug displays validation error', async ({ page }) => {
    await login(page);
    await openSection(page, 'place-categories');

    await page.locator('#add-record').click();

    const dialog = page.locator('#record-dialog');

    await dialog.getByLabel('EN', {
        exact: true
    }).fill('Duplicate Test');

    await dialog.locator('#field-slug').fill('historical');

    await dialog.getByRole('button', {
        name: 'Save changes'
    }).click();

    await expect(dialog.locator('.notice.error'))
        .toBeVisible();

    await expect(dialog).toBeVisible();
});

test('Mobile navigation', async ({ page }) => {
    await page.setViewportSize({
        width: 390,
        height: 844,
    });

    await login(page);

    await page.locator('#menu-toggle').click();

    await expect(page.locator('#sidebar'))
        .toHaveClass(/open/);

    await expect(page.locator('#menu-toggle'))
        .toHaveAttribute('aria-expanded', 'true');

    await page.locator(
        '#sidebar a[href$="/admin/places"]'
    ).click();

    await expect(page.locator('#page-title'))
        .toHaveText(sections.places.label);

    const overflow = await page.evaluate(() =>
        document.documentElement.scrollWidth > window.innerWidth
    );

    expect(overflow).toBe(false);
});
test('Image picker previews multiple images and removes a selected file', async ({ page }) => {
    await login(page);
    await openSection(page, 'foods');
    await page.locator('#add-record').click();
    const dialog = page.locator('#record-dialog');
    await expect(dialog.getByRole('button', {name:'Upload Images'})).toBeVisible();
    const buffer = Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aSRsAAAAASUVORK5CYII=', 'base64');
    await dialog.locator('#field-image-files').setInputFiles([
        {name:'one.png',mimeType:'image/png',buffer},
        {name:'two.png',mimeType:'image/png',buffer},
    ]);
    await expect(dialog.locator('.image-preview')).toHaveCount(2);
    await dialog.locator('.image-preview').first().getByRole('button',{name:'Remove'}).click();
    await expect(dialog.locator('.image-preview')).toHaveCount(1);
    await dialog.getByRole('button',{name:'Cancel',exact:true}).click();
    await expect(dialog).not.toBeVisible();
});
