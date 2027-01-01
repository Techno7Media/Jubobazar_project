# Jubo Bazar (যুব বাজার) — website

Bangla-first marketplace. The site is one HTML file (`index.html`, vanilla JS) with a PHP + MySQL back end (`api.php`, `lib.php`).

## Site needs PHP hosting

GitHub Pages cannot run PHP or MySQL. Use a PHP host such as Hostinger. This repository stores the code; GitHub Pages is not the live site.

## Files

- `index.html` — the whole front end (pages, cart, checkout, admin, vendor panel).
- `api.php` — JSON API (public routes, orders, reviews, password reset, admin routes).
- `lib.php` — shared helpers (DB, mail templates).
- `config.sample.php` — copy to `config.php` and fill in real values.
- `.htaccess` — blocks direct web access to `config.php` and `lib.php`.
- `uploads/` — product, category and banner images (stored with Git LFS).
- `sql/` — `schema.sql` for a new install, then `upgrade_v*.sql` in order for an old install.
- `.gitignore` — keeps `config.php` and other secrets out of Git.

## Hostinger setup

1. Upload the website files (`index.html`, `api.php`, `lib.php`, `.htaccess`, `uploads/`) to `public_html/`. Keep `sql/` outside the web root.
2. In hPanel, create a MySQL database and user. Import `sql/schema.sql` (new install) or the needed `upgrade_v*.sql` files (old install) in phpMyAdmin.
3. Copy `config.sample.php` to `config.php` on the server. Set `host`, `name`, `user`, `pass`, `setup_key`, `mail_from`, `mail_name` and `site_url`.
4. Set `mail_from` to an address on your domain (for example `noreply@jubobazar.com`), then send one test order and one test password reset email.
5. Open the site, log in as admin and check the shop.

Never commit `config.php` or real passwords. They stay on the server only.
