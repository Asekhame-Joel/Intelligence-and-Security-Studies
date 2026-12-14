# Intelligence & Security Studies — Igbinedion University, Okada

Website of the Department of Intelligence & Security Studies, built with Laravel.

## Requirements

- PHP 8.3 or newer with the `pdo_sqlite` extension (or MySQL if you prefer)
- Composer

## Run it locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Then open http://localhost:8000.

## Where things live

| What | Where |
| --- | --- |
| Page addresses | `routes/web.php` |
| Shared layout (head, header, footer) | `resources/views/layouts/app.blade.php`, `resources/views/partials/` |
| Page content | `resources/views/pages/*.blade.php` |
| Stylesheet, script, images | `public/css/styles.css`, `public/js/script.js`, `public/images/` |
| Contact form handling | `app/Http/Controllers/EnquiryController.php`, `app/Models/Enquiry.php` |

The navigation highlights the current page automatically (see `navlink()` in `app/helpers.php`).
Old addresses such as `/about.html` redirect permanently to the new ones (`/about`).

## Contact form

Enquiries sent through the contact page are validated and saved to the `enquiries` table.
Email delivery is not set up yet because the department's official address is still awaiting confirmation.

## Content notes

Official staff details, curriculum, news and contact details await confirmation.
Admissions links point to the official university admissions page.
The student photograph is illustrative, not an actual department photograph.
Fonts and the embedded map require internet access.

## Deploying

Point the web server's document root at the `public/` folder, set `APP_ENV=production`, `APP_DEBUG=false` and `APP_URL` in `.env`, then run `php artisan migrate --force` and `php artisan optimize`.

## Tests

```bash
php artisan test
```
# department-of-Intelligence-and-Security-Studies
