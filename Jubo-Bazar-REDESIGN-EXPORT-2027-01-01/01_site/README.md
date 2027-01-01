# Jubo Bazar — site v1 (PHP 8 + MySQL) for Hostinger Premium

Contents: `public_html/` (the website + API), `sql/schema.sql`, `sql/seed.sql` (SAMPLE data: 25 vendors, 13 products, events).

## Install (about 15 minutes)
1. **hPanel → Websites → Setup** for jubobazar.com. Choose an empty/PHP website (not WordPress). Remove the default placeholder file in `public_html`.
2. **hPanel → Databases → MySQL Databases**: create a database and a user. Write down the full database name, user and password (Hostinger adds a prefix such as `u123456789_`).
3. **phpMyAdmin** (button next to the database): open it, click **Import**, upload `sql/schema.sql`, then `sql/seed.sql`.
4. **File Manager → public_html**: upload everything inside this package's `public_html/` folder (index.html, api.php, lib.php, make_admin.php, .htaccess, uploads/).
5. Rename `config.sample.php` to `config.php`, edit it: fill in database name, user, password, and replace `setup_key` with a long random text only you know.
6. Open `https://jubobazar.com/make_admin.php`, enter the setup key, your email and a strong password (10+ characters). The file deletes itself afterwards.
7. **hPanel → Security → SSL**: make sure SSL is active and "Force HTTPS" is on.
8. Open the site, go to Account, log in: an **Admin** tab appears (orders, applications).

## What is on the home page
Cinematic hero (photo slideshow, animated headline, search), animated counters, category cards, flash sale, merchandise banner, popular products with quick add-to-cart, the story video (`uploads/story.mp4`, 30 MB — if the upload is slow, upload this file separately in File Manager), a sliding strip of the 25 entrepreneurs, plus live search suggestions, price/stock filters and a slide-out cart.
If you installed an earlier version, re-import `schema.sql` then `seed.sql` (tables changed), and replace all files in `public_html`.

## Vendor dashboard (new)
1. Log in as admin (Account page) → **Admin → Vendors**.
2. For a shop, type the owner's email, a password (10+ characters) and the commission %, then **Save**. Share those login details with the entrepreneur privately.
3. The vendor logs in at **Account**; a **Dashboard** tab appears: sales, commission and net earnings with a 7-day chart; add/edit/hide products with photo upload (JPG/PNG/WebP, 2 MB); see only their own order lines with customer contact; mark items packed/shipped; edit the shop profile.
4. If you installed an earlier version, import `sql/upgrade_v2.sql` once in phpMyAdmin (adds the item status column). Cancelling an order in admin now returns the stock automatically.
Uploaded photos go to `uploads/p/` (PHP execution is blocked in that folder by `.htaccess`).

## Admin control phase (new)
Admin now has ten tabs:
- **Stats**: sales today / 7 / 30 days, a 7-day chart, order status counts, top products and shops, low-stock and open-return counts, customers, commission earned, plus **Download orders CSV**.
- **Payouts**: per shop — delivered sales, commission (the rate fixed when each order was placed), net, already paid, balance due. Record a payout (bKash / Nagad / Bank / Cash + reference); it can never exceed the balance. Vendors see the same statement and payout history in their dashboard (Earnings & payouts).
- **Coupons**: percent or fixed, minimum order, maximum uses, expiry, enable/disable. Checked on the server at checkout.
- **Delivery**: delivery zones and fees (checkout uses these).
- **Banners**: upload promo strips and hero-slide backgrounds for the home page (falls back to the built-in ones if none).
- **Returns**: customers file a return / refund / complaint on the Track page (order ID + phone on the order); you approve, refund or reject with a note.
- **Reviews**: customer reviews from product pages arrive as pending. Approve, reject or delete each one. Approved reviews show on the product page for everyone.
Upgrading from v2: import `sql/upgrade_v3.sql` once (adds tables and columns). New install: `schema.sql` then `seed.sql` as before.

## Design upgrade (v4)
Accessibility (focus rings, skip link, contrast-checked buttons in all six palettes, pause control on the hero, bigger tap targets), motion (varied scroll reveals with staggered cards, page fades, loading skeletons, button feel, chart bars that grow), a bold hero with per-slide headlines, announcement bar and varied banners, sale/success colours and a dark-mode toggle, plus shopping touches: free-delivery progress meter, confetti after an order, order-status stepper, quick view, mobile bottom bar, sticky add-to-cart and top-seller badges.
- **Free delivery threshold** is set in Admin → Delivery (default ৳2,000; 0 turns it off) and is applied by the server at checkout.
- Upgrading from v3: import `sql/upgrade_v4.sql` once, then replace the files in `public_html`.
- Scroll-progress bar and hero parallax use newer browser features (Chrome / Edge); other browsers simply skip them.

## Product photos (all 36 done)
`uploads/products/p01.jpg … p36.jpg` hold the 1000×1000 white-background product photos (optimised, all under 220 KB). New installs use them automatically; existing installs: upload the folder, then import `sql/set_images.sql` once.

## Replacing the images
See `Jubo-Bazar-Image-Checklist.xlsx` for every image slot, exact sizes and file names. Upload files into `public_html/uploads/products`, `/vendors`, `/events` (and overwrite site-wide files in `uploads/`), then import `sql/set_images.sql` once. Existing installs first import `sql/upgrade_v5.sql` (vendor logo + cover). Shop owners can also upload their own logo and cover in Dashboard → Shop profile. Broken or missing images fall back to a neutral picture.

## Design palettes
The 🎨 tab on the left edge opens six colour themes (Classic Blue, Soft Aqua, Sunset Orange, Fresh Green, Crimson Sun, Orchid Pink — all from Color Hunt). The visitor's choice is remembered in their browser.

## Security notes
- Never share your hPanel password; this package never needs it.
- Orders are priced on the server from the database (client prices are ignored), stock is reduced when an order is placed, and the coupon JUBO10 is checked server-side.
- Passwords are stored hashed. Admin pages are checked on the server.
- Replace the sample vendors/products with real data before launch.

## Password reset
On the Account page, "Forgot password?" sends a reset link by email (works for customers and vendors). The link is valid for 1 hour and can be used once. It uses the same `mail_from` / `site_url` settings as the order emails, so test one real reset mail after install.
- Upgrading from v6: import `sql/upgrade_v7.sql` once (adds the `password_resets` table).

## Customer reviews
On a product page, a visitor can post a review (name, 1–5 stars, text 3–400 characters). The review is saved to the `reviews` table with status `pending`. It does not show on the site yet. In Admin → Reviews, approve it to show it on the product page, reject it, or delete it. Pending reviews per product are limited to 50 per hour. Logged-in reviews are linked to the account (shown with a "Yours" tag).
- Upgrading from v7: import `sql/upgrade_v8.sql` once (adds the `reviews` table).

## Not included yet
Email verification for new vendor accounts, SMS notifications, bKash/Nagad/card gateways (orders with those methods are recorded for manual confirmation).
