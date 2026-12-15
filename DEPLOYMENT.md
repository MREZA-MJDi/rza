# Production deployment

This guide assumes a Linux VPS with Nginx, PHP-FPM, Composer, Node.js and MySQL or PostgreSQL. Adapt PHP-FPM socket and database values to the server.

## 1. Prepare the server

Install the PHP extensions required by Laravel and the selected database driver. Configure the Nginx document root to the repository's `public/` directory, never the repository root.

Example Nginx server block (adjust domain, PHP-FPM socket and TLS configuration):

```nginx
server {
    listen 80;
    server_name rza.example www.rza.example;
    root /var/www/rza/public;

    index index.php;
    charset utf-8;
    client_max_body_size 25m;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt { try_files $uri /index.php?$query_string; access_log off; log_not_found off; }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Configure HTTPS before accepting customer contact details or orders. Redirect HTTP to HTTPS after the certificate is installed.

## 2. Configure production environment

Create `.env` on the server; do not commit it. At minimum:

```dotenv
APP_NAME="RZA Digital Studio"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://rza.example
APP_TIMEZONE=Asia/Tehran
APP_LOCALE=fa
APP_FALLBACK_LOCALE=fa

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rza
DB_USERNAME=rza
DB_PASSWORD=CHANGE_ME

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local

ADMIN_EMAIL=admin@rza.example
ADMIN_PASSWORD=USE_A_LONG_UNIQUE_PASSWORD

STUDIO_NAME=RZA
STUDIO_CONTACT_EMAIL=hello@rza.example
STUDIO_LEAD_EMAIL=hello@rza.example

MAIL_MAILER=smtp
MAIL_HOST=YOUR_SMTP_HOST
MAIL_PORT=587
MAIL_USERNAME=YOUR_SMTP_USERNAME
MAIL_PASSWORD=YOUR_SMTP_PASSWORD
MAIL_SCHEME=tls
MAIL_FROM_ADDRESS=hello@rza.example
MAIL_FROM_NAME="RZA Digital Studio"

PAYMENT_DRIVER=manual
ZARINPAL_SANDBOX=true
```

Use a strong unique administrator password on first setup. Do not put credentials in the repository or send them in a chat. Once the first admin exists, the seeder uses `firstOrCreate` and does not reset that password on subsequent deployments.

Keep the same `APP_KEY` for an existing installation. Changing it can invalidate encrypted values and sessions.

## 3. First deployment

```bash
cd /var/www/rza
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader
npm ci
npm run build
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Run `php artisan key:generate` only once, when creating the first environment and no `APP_KEY` exists. For an existing installation, preserve its key.

Set ownership and permissions so the PHP-FPM user can write to `storage/` and `bootstrap/cache/`. Keep application source and `.env` outside the public web root.

## 4. Queue worker

Project inquiries are stored in the database and an email notification is queued. Keep a worker running under Supervisor or systemd:

```bash
php artisan queue:work database --sleep=3 --tries=3 --timeout=90
```

After updating code, restart workers:

```bash
php artisan queue:restart
```

If email is not configured, the inquiry will still appear in the admin inbox at `/admin/studio-leads`; notifications will not reach the mailbox until SMTP and the queue worker are operational.

## 5. Safe update after initial deployment

```bash
cd /var/www/rza
git fetch origin
git checkout main
git pull --ff-only origin main
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader
npm ci
npm run build
php artisan down
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart
php artisan up
```

Take a database and private-storage backup before migrations or destructive changes. Review the release diff before switching production to a new branch or commit.

## 6. Pre-launch checklist

- [ ] Domain resolves to the VPS and HTTPS certificate is valid.
- [ ] Nginx document root points to `public/`.
- [ ] `APP_ENV=production` and `APP_DEBUG=false`.
- [ ] Existing `APP_KEY` is preserved.
- [ ] Database connection and migrations succeed.
- [ ] Admin login works with a unique password.
- [ ] `/admin/studio-leads` is protected and opens for an administrator.
- [ ] A test inquiry is stored and visible in the admin inbox.
- [ ] SMTP notification is received with a running queue worker.
- [ ] `/robots.txt` and `/sitemap.xml` return valid responses.
- [ ] Public routes, product catalog and project pages are reviewed on desktop and mobile.
- [ ] Backup and restore have been tested.
- [ ] Payment remains manual until the actual gateway is verified with provider credentials and end-to-end tests.
- [ ] Only accurate, approved work and genuinely available products are published.
