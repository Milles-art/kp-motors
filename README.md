# Kaypee Motors

The Kaypee Motors website and staff desk, rebuilt as a single Laravel app:
public site, vehicle catalogue, test-drive booking and an admin panel, all
rendered with Blade from MySQL.

## Stack

- Laravel 13 (PHP 8.4+), MySQL/MariaDB
- Blade + Tailwind CSS 4 (Vite)
- Session auth for staff (admin flag on `users`)

## Run

```bash
# 1. Database (uses the shared local MariaDB on 127.0.0.1:3307, db kp_motors)
php artisan migrate --seed

# 2. Frontend assets
npm install
npm run build        # or npm run dev while editing

# 3. App
php artisan serve    # http://localhost:5181
```

`.env` points at the local database (`DB_PORT=3307`, database `kp_motors`, user
`kipanya`). Adjust `DB_*` for another server.

## Admin

The staff desk lives at `/admin` (sign in at `/admin/login`). Credentials come
from `ADMIN_EMAIL` / `ADMIN_PASSWORD` and are created by
`php artisan db:seed --class=AdminUserSeeder`:

- Leads: every test-drive request with status tabs, counts, detail view,
  follow-up status changes and notes.
- Stories: driver testimonials with photo upload, reorder, publish toggle,
  edit and delete. Drafts never appear on the public site.

## Public site

| Route | Page |
|---|---|
| `/` | Home: scroll hero, marquee, lineup, story, driver stories, projects, contact |
| `/vehicles` | Lineup with Personal/Business filter and compare table |
| `/vehicles/{slug}` | Vehicle detail: specs, range and charging, use cases, ownership, reliability |
| `/story` | The Kaypee story in chapters |
| `/projects` | Use cases, delivered projects and fleet CTA |
| `/contact` | Contact details, map and FAQ |
| `/test-drive` | 4-step booking wizard (`?vehicle=<slug>` skips step 1) |

Bookings are stored in `test_drives`; team notes and status history in
`lead_notes`; testimonials in `driver_stories`; the catalogue in `vehicles`.

## Testing

```bash
php artisan test
```

Feature tests cover the public pages, the booking flow and validation
(including the per-phone spam guard), admin auth, lead status/notes and story
management. Tests run on in-memory SQLite.

## Structure

- `app/Http/Controllers/Site` – public pages and booking
- `app/Http/Controllers/Admin` – auth, leads, stories
- `app/Http/Middleware/EnsureAdmin.php` – staff-only gate
- `app/Models` – `Vehicle`, `TestDrive`, `LeadNote`, `DriverStory`, `User`
- `config/site.php` – contact details, nav, booking label maps
- `database/seeders/VehicleSeeder.php` – the vehicle catalogue
- `resources/views/public` – public Blade pages
- `resources/views/admin` – staff desk
- `public/images` – vehicle photos and brand imagery
