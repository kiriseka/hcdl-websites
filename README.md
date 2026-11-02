# HCDL website

The website of the Human-Centered Design Lab (인간중심설계연구실), Kyung Hee University. It replaces the old Wix site (kyungheehcdl.wixsite.com/hcdlab). Every piece of content is edited in an admin panel, in Korean and English, without touching code.

Built with Laravel 13, Filament 5 (admin panel), Filament Shield and spatie/laravel-permission (roles and permissions), spatie/laravel-translatable (KO/EN content), Tailwind CSS 4 and Alpine.js.

## Requirements

- PHP 8.4 or newer, with the `gd`, `intl` and `zip` extensions
- MySQL 8 (or MariaDB)
- Composer 2
- Node 20.19+ or 22+ (only to build the CSS/JS)

## Setup

1. Install the dependencies and create your `.env`:

   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   ```

2. Fill in these values in `.env`:
   - the database settings (`DB_*`)
   - `APP_URL`
   - `ADMIN_PATH` (see [The hidden admin login](#the-hidden-admin-login))
   - `ADMIN_EMAIL` and `ADMIN_PASSWORD` for the first super admin

3. Create the database and build the assets:

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   ```

`db:seed` creates three things:
- the four roles
- the first super admin account
- all content from the old Wix site, including the photos bundled in `database/seeders/assets`

On a server, you can leave `ADMIN_PASSWORD` empty and create the account interactively instead:

```bash
php artisan make:filament-user
php artisan shield:super-admin
```

For local development, `composer run dev` starts the server, the queue and Vite together.

## The hidden admin login

The admin panel, including its login page, lives at a secret URL:

```
https://your-domain/{ADMIN_PATH}/login
```

- **Pick a long, random `ADMIN_PATH`** in production, for example `hcdl-staff-7f3k9q2m`. Share it only with lab staff and bookmark it. To change it, edit `.env` and run `php artisan config:cache`.
- **Nothing on the public site links to it.** It is not in `robots.txt` either, because listing it there would reveal it.
- **There are no guessable entry points.** `/admin`, `/login`, `/register` and `/dashboard` all return 404, and the tests check this. Visitors cannot register; only admins create accounts.
- **Search engines are told not to index it.** Every admin response sends `X-Robots-Tag: noindex, nofollow`, so even a leaked URL won't appear in search results.
- **Failed logins are throttled.** Filament does this by default.

A hidden URL is obscurity, not security. Strong passwords are still what matter most. When the lab wants more protection, two extension points are prepared:

- **Two-factor authentication:** uncomment `->multiFactorAuthentication(...)` in `app/Providers/Filament/AdminPanelProvider.php` and add the column described in Filament's multi-factor docs.
- **IP allowlist:** `config/admin.php` reserves an `allowed_ips` setting for a middleware that answers 404 to any other address.

## Roles

| Role | Can do |
| --- | --- |
| Super Admin | Everything, including creating roles and choosing their permissions (**Settings → Roles**) |
| Admin | All content, accounts and site settings. Cannot edit roles. |
| Editor | Pages, menu, news, members, research areas, projects, publications and albums |
| Member | Only **My profile**: their own member page, photo and password |

To let a student edit their own profile:
1. Create an account for them under **Settings → Accounts** and give it the *member* role.
2. Open their profile under **Lab → Members & alumni** and pick that account under **Login account**.

## Editing content

- **Pages** are built from sections, such as a hero banner, text, image with text, cards, numbers, member list, publication list, project list, news, albums, and contact details with a map. Sections can be added, reordered, duplicated and removed. Any page can be added to the menu.
- **Menu** sets the order of the top-level menu items. Open an item to manage its dropdown entries.
- **Site settings** holds the lab name, logos, address, phone, email, map link, footer links and search-engine description.
- **Members & alumni, projects, publications, research areas, albums and news** are lists that the page sections pull from automatically.

Every text field has **한국어** and **English** tabs. Filling in one language is enough: visitors see the other language as a fallback until it is translated. Short interface labels such as "Read more" live in `lang/ko/site.php` and `lang/en/site.php`.

## Tests

```bash
php artisan test --compact
```
