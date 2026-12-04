# SS Interior Studio — Website & CMS (v2)

Modern, SEO-friendly single-page website for **SS Interior Studio** (Dhaka) with a full admin CMS.

- **Stack:** Laravel 13 · Vue 3 (SPA, Vue Router, Pinia) · Tailwind CSS 4 · MySQL 8 · Sanctum
- **UI:** vue-sonner toasts · SweetAlert2 confirmations · Tiptap rich-text editor · drag & drop ordering
- **Light / dark / system theme**, fully responsive (mobile → desktop)

## Features

**Website** — Home (hero slider, about, stats, services, featured portfolio, process, testimonials, team, journal, CTA) ·
Services + detail · Portfolio with category filters and per-project photo galleries (masonry / grid / carousel + full-screen
lightbox with swipe & keyboard) · Team (4 switchable designs) · Journal (blog) · Contact form (spam honeypot, rate limited) ·
WhatsApp button.

**CMS (`/admin`)** — Dashboard · Projects & galleries (bulk photo upload, auto WebP optimisation, captions, drag reorder,
choose cover) · Categories · Hero slider · Services · Team & departments (drag between departments, change team page design) ·
Testimonials · Journal articles · Messages inbox · Site settings (brand, logos, contact, hours, social, home-page texts,
theme colours & presets, heading font, SEO & tracking IDs, footer) · My account.

**SEO** — Server-rendered `<title>`, description, canonical, Open Graph and JSON-LD (`InteriorDesigner`) per URL, real 404
status codes, `/sitemap.xml`, `/robots.txt`, 301 redirects from old-site URLs (`/portfolio/{id}`, `/service-details`).

## Local setup

```bash
composer install
npm install
cp .env.example .env && php artisan key:generate
# set DB_* and ADMIN_EMAIL / ADMIN_PASSWORD in .env
php artisan migrate --seed
php artisan storage:link
npm run build        # or: npm run dev
php artisan serve
```

Admin login: `/admin/login` with `ADMIN_EMAIL` / `ADMIN_PASSWORD` from `.env` (a random password is printed if left empty).

### Importing content from the old site (one time)

Import the old SQL dump into a separate database, then set in `.env`:

```
LEGACY_DB_DATABASE=ss_legacy
LEGACY_PUBLIC_PATH="/path/to/old-site/public"
```

and run `php artisan db:seed --class=LegacyImportSeeder`. It imports portfolio categories, projects (extracting the photos
embedded in the old project descriptions into real galleries) and team members with photos. Safe to re-run.

## Production deployment

1. `.env`: `APP_ENV=production`, `APP_DEBUG=false`, correct `APP_URL` (https), DB credentials, a strong `ADMIN_PASSWORD`.
2. `composer install --no-dev --optimize-autoloader`
3. `npm ci && npm run build` (or upload the built `public/build` folder)
4. `php artisan migrate --force --seed` (first deploy) · `php artisan storage:link`
5. `php artisan optimize`
6. Point the web root to `public/`. Make `storage/` and `bootstrap/cache/` writable.
7. Change the admin password from **Admin → My account** after first login.
8. Submit `https://your-domain/sitemap.xml` in Google Search Console.

## Tests

```bash
php artisan test
```

---
Developed by [RotexIT](https://rotexit.com)
