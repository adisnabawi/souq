## SOUQ

An application built on the Laravel framework to post ads, like a marketplace. This project is intended to help universities or any organization host their own marketplace platform. Contributions are welcome to help maintain this repository.

Currently hosted at <a href="https://souq.iium.edu.my">souq.iium.edu.my</a> with some customization.

## Screenshots

![Souq home page](docs/screenshots/home-v2.png)

| Browse ads | Ad details |
| --- | --- |
| ![Listing page with filters](docs/screenshots/listing-v2.png) | ![Product page](docs/screenshots/product-v2.png) |

<p align="center">
  <img src="docs/screenshots/mobile-v2.png" alt="Souq on mobile: home page, ad page and footer, with the bottom tab bar" width="860">
</p>

<sub>Screenshots use the local demo data from `DemoSeeder`.</sub>

## Features

- Post free ads with up to 10 pictures, then edit, mark as reserved/sold, withdraw or delete them
- Browse and search by category, sub-category, campus and price, with sorting
- Like ads and keep them in "My Likes"
- Public seller profiles. A seller's phone number (optional, set in Account settings) is only shown to signed-in users, with Call and WhatsApp buttons
- "How To" guide with safety tips and an FAQ

## Requirements

- PHP **8.4** or newer (extensions: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- Composer 2
- MySQL 8 / MariaDB 10.6+
- Node.js 20+ and npm (to build the front-end assets)

## Tech stack

- [Laravel 13](https://laravel.com/docs)
- Blade views with Bootstrap 5 (public pages) and Tailwind CSS 4 + Alpine.js (auth pages and dashboard)
- [Vite](https://vite.dev) for asset bundling

## Installation and Setup

```bash
git clone https://github.com/adisnabawi/souq.git
cd souq

composer install
cp .env.example .env          # then set your DB_* values in .env
php artisan key:generate

php artisan migrate
php artisan db:seed           # categories, sub-categories, locations and statuses
                              # (+ demo users and ads when APP_ENV=local)
php artisan storage:link      # makes uploaded ad pictures publicly reachable

npm install
npm run build                 # or `npm run dev` while developing

php artisan serve
```

Open <http://localhost:8000>.

> Compiled assets in `public/build` are not committed, so run `npm run build` on every deploy.

## Demo data for local development

`php artisan db:seed` also runs `DemoSeeder` when `APP_ENV=local`. It creates 4 demo accounts, 30 ads across every category with generated placeholder pictures, and some likes. You can also run it on its own:

```bash
php artisan db:seed --class=DemoSeeder
```

| Email | Password |
| --- | --- |
| `demo@souq.test` | `password` |
| `aisyah@souq.test` | `password` |
| `hakim@souq.test` | `password` |
| `nurul@souq.test` | `password` |

The seeder is safe to run more than once. It skips creating ads if the demo ads already exist. Never run it in production.

## Development

Run the test suite:

```bash
php artisan test
```

Check and fix coding style (PSR-12, configured in `phpcs.xml`):

```bash
composer lint       # vendor/bin/phpcs
composer lint:fix   # vendor/bin/phpcbf
```

## Upgrading from v1.0.0 (Laravel 8)

Version 2 moves the app to Laravel 13 and PHP 8.4. If you are upgrading an existing install:

1. Make sure the server runs PHP 8.4+.
2. Run `composer install`, then `php artisan migrate`. A new migration adds the tables Laravel 11+ uses for sessions, cache, queued jobs and password resets. It skips any table that already exists.
3. Rebuild the assets with `npm install && npm run build` (Laravel Mix was replaced by Vite).
4. Review your `.env` against `.env.example`. A few keys were renamed in recent Laravel versions, for example `CACHE_DRIVER` → `CACHE_STORE` and `FILESYSTEM_DRIVER` → `FILESYSTEM_DISK`. The old `CACHE_DRIVER` key is still honoured as a fallback.
5. A new migration adds an optional `phone` column to `users`.
6. Uploaded pictures now go to the `public` disk (`storage/app/public`), which is the same folder used before. Run `php artisan storage:link` if `public/storage` is missing.

## Security

v2 also includes a security pass:

- Ad descriptions are HTML-escaped (fixes stored XSS on the product page).
- AngularJS (end-of-life, with known vulnerabilities) was removed and replaced with a small plain-JavaScript helper.
- jQuery was updated from 2.2.4 to 3.7.1, with Subresource Integrity.
- Deleting a picture now requires a `DELETE` request with a CSRF token. It was a plain link before, so other sites could trigger it.
- Uploads are limited to JPEG/PNG images up to 5 MB, saved under random names, with at most 10 pictures per ad.
- Category, sub-category, location and status IDs are checked against the database. Listing filters are validated.
- Rate limiting is applied to registration, password reset, ad posting, uploads and likes.
- Password reset no longer reveals whether an email address is registered.
- A strict Content Security Policy is sent on every page. Scripts only run from this site, the pinned CDNs or inline blocks carrying a per-request nonce, with no `unsafe-inline` or `unsafe-eval` for scripts. Plugins, framing by other sites and posting forms to other sites are blocked.
- Other security headers: `Strict-Transport-Security` (over HTTPS), `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`, `Cross-Origin-Resource-Policy` and `X-Permitted-Cross-Domain-Policies`. `X-Powered-By` is removed.
- The ShareThis widget, which loaded third-party scripts and trackers, was replaced with plain share links.

### Content Security Policy

The policy is built in `app/Http/Middleware/SecurityHeaders.php`, with settings in `config/security.php`:

| `.env` key | Default | What it does |
| --- | --- | --- |
| `CSP_ENABLED` | `true` | Turn the policy off entirely |
| `CSP_REPORT_ONLY` | `false` | Report violations without blocking, to try a change safely |
| `CSP_REPORT_URI` | empty | Where browsers send violation reports |
| `HSTS_MAX_AGE` | `31536000` | HSTS lifetime in seconds |

Any new inline `<script>` or `<style>` needs the nonce: `<script nonce="{{ Vite::cspNonce() }}">`. Loading from a new CDN means adding its origin in the middleware.

In production also set `SESSION_SECURE_COOKIE=true` (HTTPS only). Laravel adds these headers to pages it renders. Static files (images, CSS, JS) are served by your web server, so add `X-Content-Type-Options: nosniff` and HSTS there too.

## Security Vulnerabilities

If you discover a security vulnerability in this application, please email Adis at [adisazizan@gmail.com](mailto:adisazizan@gmail.com) instead of opening a public issue.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
