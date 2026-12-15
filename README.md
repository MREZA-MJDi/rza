# RZA — Digital Product Studio

RZA is a Laravel application for a digital product studio. It combines a public studio website, project inquiry intake, a product catalog, customer accounts, an admin workspace and the existing invitation/product modules.

The public website is designed to explain the work, show only approved case studies and products, and let a prospective client submit a structured project brief. It does not publish repository links or private source code.

## Requirements

- PHP 8.2+
- Composer 2
- Node.js 20+ and npm
- A database supported by Laravel (SQLite for local development; MySQL or PostgreSQL recommended for production)
- A web server configured with the document root set to `public/`

## Local setup

```bash
git clone <your-private-or-internal-repository-url>
cd rza
cp .env.example .env
mkdir -p database && touch database/database.sqlite
composer install
php artisan key:generate
npm ci
npm run build
php artisan migrate --seed
php artisan storage:link
php artisan test
```

Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` before the first production seed. The seeder does not create a known default password and does not overwrite an existing administrator password.

For local development, run the Laravel server, queue worker and Vite together:

```bash
composer dev
```

## Public site

- `/` — RZA studio home, services, verified work, products and project inquiry form.
- `/solutions` — public casebook. Only projects marked as published are exposed.
- `/shop` — software and digital product catalog.
- `/academy` — learning content.
- `/tricks` — articles and technical notes.
- `/sitemap.xml` — sitemap generated from public routes and published content.
- `/robots.txt` — crawler policy; private account, checkout, admin and download paths are disallowed.

The legacy `/workshop` and `/post-office` paths redirect to the relevant sections on the new home page. `/portfolio` remains a legacy redirect to the storefront; the actual public casebook is `/solutions`.

## Project inquiries

The home-page form posts to `POST /studio/leads`. Requests are validated, rate-limited and saved to `studio_leads`. A honeypot field provides basic bot filtering. Public responses expose only the reference number, not the submitted contact details.

Administrators can review and update inquiries at:

- `/admin/studio-leads`
- `/admin/studio-leads/{id}`

The inbox remains the source of truth even when email is not configured. To receive email notifications, set `STUDIO_LEAD_EMAIL` (or `ADMIN_EMAIL`) and configure the `MAIL_*` environment variables. Production uses the database queue by default; keep a queue worker running:

```bash
php artisan queue:work --sleep=3 --tries=3 --timeout=90
```

The inquiry notification is queued. A queue worker is required for delivery; requests are still stored if mail is unavailable.

## Deploying

See [DEPLOYMENT.md](DEPLOYMENT.md) for the production checklist, Nginx example, queue worker and safe update commands.

Minimum production environment:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://your-domain.example`
- A stable `APP_KEY` (never regenerate it on an existing installation)
- Production database credentials
- `ADMIN_EMAIL` and a strong `ADMIN_PASSWORD` only for first administrator creation
- SMTP settings and `STUDIO_LEAD_EMAIL` for inquiry notifications
- `QUEUE_CONNECTION=database` plus a supervised queue worker
- HTTPS and a web server document root pointing to `public/`

Build assets during deployment with `npm ci && npm run build`. The app uses locally built CSS and local font files for its public UI; it does not require Google Fonts or Tailwind CDN for the new home, storefront shell or admin shell.

## Payments

The default payment driver is `manual`. Do not enable a live Zarinpal integration until merchant credentials, callback URLs, amount verification and sandbox/live transactions have been tested against the provider's current requirements. The repository's earlier payment flow was not verified as production-ready. Never describe a payment as successful based only on a browser redirect; verify it server-side.

## Portfolio and public proof

Only publish projects for which the studio has permission to show the material. Remove customer names, credentials, private URLs and confidential screenshots unless disclosure is authorized. Do not invent metrics, testimonials or client logos. A concept, internal product and completed client delivery must be labeled distinctly.

The public site intentionally does not expose GitHub repository links or source-code URLs. Software products should be listed for sale only after their demo, installation instructions, license terms, version and support scope are ready.

## Testing

```bash
composer validate --strict
npm ci
npm run build
php artisan test
```

GitHub Actions runs the build and Laravel test suite on pushes and pull requests.
