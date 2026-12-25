# TITIR — Titi Rent-a-Car (Antigua)

## 1. What this site is

The website for Titi Rent-a-Car (titirentacarantigua.com), Falmouth Harbour, Antigua. Pages: Rentals (home, with
the header video, a date search and every vehicle), the rental form (`/rental-form`), Info & FAQ (`/faq`) and
Contact (`/contact`). The menu also links to Titi Vacation Homes and TITO 2 Charters (other sites).

- **Rental requests** are sent from the rental form's four steps (vehicle, details, add-ons, quote). The server
  checks them, works out the price itself (`app/data/pricing.php`), **stores** them (admin → Requests) and
  emails the office (the addresses in `CONTACT_EMAIL`) and the customer. Nothing is paid or booked online: the
  office replies to confirm. VIP vehicles have no price ("Price on Request") and need no driving licence.
- **Contact messages** are emailed to the same addresses and not stored.
- Both forms have a hidden spam field, a rate limit and hCaptcha.
- **The admin portal** at `/admin`: the requests, the vehicles (prices, insurance, photo, shown or not, the VIP
  order) and the prices that apply to every vehicle (low seasons, insurance classes with their excess, add-ons).
  The page texts are fixed HTML (section 3).

Built on Tropical core (`core/`, see `core/VERSION`); the rules every site follows are in `core/STANDARD.md`.

Search engines may list the site on production: pages say `index, follow` there (with a canonical link), and
`noindex, nofollow` on staging, locally and on the 404 page (`app/partials/header.php`). Staging also sends an
`X-Robots-Tag` header on every response (core and `public/.htaccess`). `public/sitemap.xml` lists the public
pages; keep it in step when a page is added.

## 2. Where it lives

| | |
|---|---|
| Production | https://www.titirentacarantigua.com (branch `main`); titirentacarantigua.com without www redirects here |
| Staging | https://staging.titirentacarantigua.com (branch `staging`) |
| Server | Tropical Studios InMotion VPS, cPanel account in `site.json` |
| Code on the server | `/home/<cpanel user>/sites/titirentacarantigua.com/production/` and `…/staging/`, outside `public_html`; each domain's document root is that folder's `public/` |
| Database | MySQL; name and user are in the server's `.env` (`DB_NAME`, `DB_USER`) |
| Email | PHP `mail()` from the server (`MAIL_DRIVER=mail`), sent as request@titirentacarantigua.com; recipients in `.env` |
| Spam check | hCaptcha (keys in `.env`) |
| PHP | 8.1 or newer (version in `site.json`) |

## 3. How to edit content

**Log in at `/admin`.** Saving never reloads the page: forms are sent in the background and the result appears
in place, with the message as a pop-up at the bottom. Every change is recorded in the audit log, with what it
was before and after.

- **Requests.** Every rental request, newest first, with tabs for New, Confirmed and Cancelled; the menu shows
  how many are New. A request shows the customer, the rental and the quote as it was when sent (later price
  changes do not change it). Mark it Confirmed or Cancelled once you have dealt with it; the customer is not
  emailed about that, so reply to them as before.
- **Vehicles.** Every vehicle with its prices. On a vehicle's page: name, type (the filter on the home page),
  insurance class, seats, the 1-day price, the low- and high-season 2+ day prices, insurance per day, 4WD,
  manual, "Shown on the site" and the photo. Rental vehicles are listed on the site cheapest first by the 1-day
  price; a vehicle in class **VIP** is a VIP vehicle (no price, no licence, chauffeur-driven), listed after them
  in the order set by dragging under "VIP order". Deleting a vehicle cannot be undone; untick "Shown on the
  site" to hide it instead.
- **Prices & seasons.**
  - *Low seasons*: month-day ranges, the same every year (06-01 to 07-14 is 1 June to 14 July). A rental of 2
    days or more pays, for each day, the vehicle's low-season 2+ day rate on a low-season day and its
    high-season rate on any other day. A 1-day rental pays the 1-day price.
  - *Insurance classes and excess*: the amount the rental form shows with the insurance option ("available for
    damage in excess of $…"). A class in use by a vehicle cannot be deleted.
  - *Add-ons*: extras charged per day (the child seat). Untick "Offered" to take one off the form.
- **Admin users, Audit log, Password:** manage the admin accounts.

**Everything else** is plain HTML in `app/pages/` (the home page texts, the FAQ, the contact details, the rental
form's wording and terms), the menu and footer in `app/partials/`, and the emails in `app/partials/emails/`.
Edit the words between the tags; leave anything inside `<?= ... ?>` or `<?php ... ?>` alone. Then: commit → push
to `staging` → check the staging site → open a pull request from `staging` into `main` on GitHub → merge.

Styles are in `public/assets/css/site.css` (the old site's stylesheet, ported); behaviour (menu, FAQ, vehicle
filter, date search, the rental form's steps and quote, sending the forms) in `public/assets/js/site.js`. **The
quote on the rental form is worked out twice**, in `site.js` for the customer to see and in
`app/data/pricing.php` for what is stored and emailed; a change to the price rules goes in both. The fonts
(Poppins and Agbalumo, SIL Open Font License) are in `public/assets/fonts/`; the header video and its poster in
`public/assets/video/` (re-encoded from the 75 MB original to about 6 MB; replace both files to change it).

## 4. Running it locally

Needs PHP 8.1+ (with `mysqli`, `curl` and `gd`) and a local MySQL or MariaDB (MAMP is fine).

```sh
cp .env.example .env              # set APP_ENV=local, APP_URL=http://127.0.0.1:8080, your DB_* values, MAIL_DRIVER=log
mysql -u USER -p DB_NAME < database/migrations/0001_baseline.sql     # the old site's vehicles table
php core/bin/migrate.php --mark-applied=site/0001_baseline.sql
php core/bin/migrate.php          # every other table, with the seasons, classes and add-ons filled in
mysql -u USER -p DB_NAME < database/seeds/0001_sample_vehicles.sql   # the vehicles (local only)
php app/bin/import-vehicle-photos.php                                # vehicle photos into public/uploads/vehicles/
php core/bin/create-admin.php you@example.com "Your Name"            # asks for a password
php -S 127.0.0.1:8080 -t public public/index.php
```

Then open http://127.0.0.1:8080 and http://127.0.0.1:8080/admin. Vehicle photos are not in the working tree; the
import script reads the old site's set from git history (photos changed later in the admin are only on the
server). With `MAIL_DRIVER=log`, emails are written to `storage/logs/mail.log` instead of being sent. For the
forms, use hCaptcha's test keys (in `.env.example`): the box always passes.

Before pushing, run `php core/bin/check-layout.php` (it checks the repo still matches the standard layout).

## 5. Deploying

Push to `staging` → staging.titirentacarantigua.com within a minute or two. Merge a pull request from `staging`
into `main` → production. Nobody pushes to `main` directly.

How it works: on every push GitHub runs the `ci` workflow. Its `checks` job checks PHP syntax and the layout.
When that passes on `staging` (or on `main`, for a merged pull request from `staging`), the `deploy` job rings
the site's deploy doorbell (`https://<domain>/_deploy`) and waits. The server then runs `core/bin/deploy.sh`,
which verifies the commit with GitHub again, backs up the database to `storage/backups/`, runs the new
migrations and switches the site to the new commit. If anything is wrong (uncommitted changes on the server,
failed checks, a failed migration) the site stays as it was and the `deploy` job fails on GitHub with the reason.
A direct push to `main` is never deployed. Log: `storage/logs/deploy.log`. Deploys never touch `public/uploads/`,
`storage/` or `.env`.

**Setting up a checkout on the server** (once per branch; production uses `main` and `production/`):

1. cPanel → Git Version Control → Create: clone `https://github.com/<owner>/<repo>.git` into
   `/home/<cpanel user>/sites/titirentacarantigua.com/staging`, branch `staging`.
2. Database: staging gets its own copy of the live database (export, import into a new one); production keeps
   the existing database. Give the user SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, REFERENCES on it.
3. Create `.env` from `.env.example` and `chmod 600 .env`:
   - `APP_ENV=staging`, `APP_URL=https://staging.titirentacarantigua.com` (production: `APP_ENV=production`,
     `APP_URL=https://www.titirentacarantigua.com`) and the `DB_*` values.
   - `MAIL_DRIVER=mail`, `MAIL_FROM=request@titirentacarantigua.com`, `MAIL_FROM_NAME=Titi Rent A Car`.
   - `CONTACT_EMAIL`: the addresses that get the rental requests and contact messages (the old site's
     `includes/env.php` listed them). Several are allowed, comma-separated; the first is the reply-to address
     on the customer's confirmation.
   - `HCAPTCHA_SITE_KEY` and `HCAPTCHA_SECRET_KEY`: staging may use the test keys; production needs real ones
     from the hCaptcha dashboard.
   - On staging, set `MAIL_REDIRECT_TO` to your own address: every email then goes only to you. Leave it empty
     to send nothing and only log.
4. Point the domain's document root at `…/staging/public` (untick "Share document root") and set its PHP
   version in MultiPHP Manager. If cPanel changes `public/.htaccess`, undo that change
   (`git checkout -- public/.htaccess`) so the checkout stays clean.
5. In Terminal, from the checkout:
   - `php app/bin/check-schema.php`: compares the database with `database/migrations/0001_baseline.sql` (read-only).
     It must say "The database matches the baseline"; if it lists a PROBLEM, stop and sort that out first.
   - `php core/bin/migrate.php --mark-applied=site/0001_baseline.sql` (the table already exists and the file
     would fail on it), then `php core/bin/migrate.php`: core's admin tables and `0002`–`0007` (photo names,
     insurance classes, low seasons, add-ons, requests, the forms' rate limit), each filled with what the old
     site had written into its code.
   - `php app/bin/import-vehicle-photos.php` copies the old site's vehicle photos (from git history, commit
     `4e55114`) into `public/uploads/vehicles/` (`700/` for the site, at most 700 px wide; `original/`) and sets
     each vehicle's photo. Or give the old site's folder:
     `php app/bin/import-vehicle-photos.php ~/public_html/_domains/titirentacarantigua.com`. `--dry-run` shows
     what it would do.
   - `php core/bin/create-admin.php <email> "<name>"`.
6. Doorbell: generate a secret (`openssl rand -hex 32`), put it in the checkout's `.env` as `DEPLOY_SECRET=…` and
   in the GitHub repo as the Actions secret `DEPLOY_SECRET` (same value for staging and production).
7. Optional: cPanel → Cron Jobs → every 15 minutes, a safety net that retries a deploy if a ring was lost
   (without it, re-run the failed `deploy` job on GitHub):
   `/bin/bash /home/<cpanel user>/sites/titirentacarantigua.com/staging/core/bin/deploy.sh`

Old addresses keep working: `/faq.php`, `/contact.php`, `/index.php?page=…`, `/rental-form.php?v=…&itinS=…`
(→ `/rental-form`, dates kept), `/images/…` and `/videos/…` redirect to the new ones (`app/redirects.php` and
`app/routes.php`).

## 6. Server-only data and backups

None of these are in git; they exist only on the server and must be backed up there:

- `.env` — settings, database password, hCaptcha keys, email addresses
- `public/uploads/` — vehicle photos (`vehicles/700/` for the site, `vehicles/original/` as uploaded)
- `storage/` — logs, sessions, cache, and the database backup taken before each deploy (`storage/backups/`, newest 10)
- the MySQL database (vehicles, prices, rental requests, admin accounts and the audit log)

## 7. Database

Schema changes are plain SQL files in `database/migrations/`, applied in file-name order by
`php core/bin/migrate.php` (core's own tables come from `core/migrations/`). Applied files are recorded in the
`schema_migrations` table and never run twice. `--dry-run` lists what would run.

To change the schema, add the next numbered file (e.g. `0008_add_vehicle_colour.sql`) with one change in it.
Never edit a migration that has already run anywhere.

**Additive only:** during a deploy, the old code may briefly run against the new schema. Add tables and nullable
columns; do not rename or drop anything in the same release as the code that stops using it.

`0001_baseline.sql` describes the one table the old site had. On a database that already has it, check it with
`php app/bin/check-schema.php`, then record the file without running it:
`php core/bin/migrate.php --mark-applied=site/0001_baseline.sql`.

Tables:

- `vehicles`: name, type, insurance class (`category`; `VIP` = a VIP vehicle), the 1-day and 2+ day prices,
  insurance per day, seats, 4WD, manual, photo (`image`), `showing`, and `vip_order`. `price_week_high` and
  `price_week_low` are left from the old site and not used.
- `vehicle_categories`: each insurance class's excess. `low_seasons`: the low-season date ranges. `add_ons`:
  the extras on the rental form.
- `rental_requests`: every request as sent (vehicle name, prices and add-ons copied in), with its status.
- `form_attempts`: the forms' rate limit (one row per submission, cleared after a day).
- `admin_users`, `admin_audit_log`, `admin_login_attempts`, `schema_migrations`: core's.

`database/seeds/` holds sample data for local development only. Never load it on staging or production.
