# Bucketlist ✨

A warm, glassy bucket-list app: **dream it → do it → remember it**. Built with Laravel 13, Inertia + Vue 3, Tailwind CSS v4 and a Filament admin panel. Full concept in [`APP_IDEA.md`](APP_IDEA.md).

## Running it

Served by Laravel Herd at **http://bucketlist-app.test** — no server command needed.

```sh
composer install
npm install
cp .env.example .env && php artisan key:generate   # first time only
touch database/database.sqlite                     # first time only
php artisan migrate:fresh --seed
npm run build          # or: npm run dev (hot reload while developing)
```

## Demo accounts (seeded)

| Who | Email | Password | Notes |
|---|---|---|---|
| Florian (admin) | florian.geense@gmail.com | `password` | Full demo list, admin panel access |
| Emma / Noah / Mila | emma@example.com etc. | `password` | Friends with public lists & completions |

- **App**: http://bucketlist-app.test (login with any account above)
- **Admin panel**: http://bucketlist-app.test/admin (Florian only) — manage users, dreams, and curate the Discover feed
- **Public share pages**: http://bucketlist-app.test/@florian · /@emma · /@noah · /@mila

## What's inside

- **Dreams** with categories, milestones, budgets/savings, target-date countdowns, cover photos, per-item public/private visibility, and a sealed "time capsule" note revealed on completion
- **Completion flow** → celebration animation → memory (story + photos) → *Memories* timeline grouped by year
- **Themes**: Golden Hour, Meadow, Lavender Dusk, Midnight Ember, Dynamic (palette shifts per screen) — picked at registration, switchable in Settings
- **Social**: follow friends, completion feed, in-app profiles, public `/@username` webpage
- **Sync API** (`/api/v1`, Sanctum tokens): batch upsert by client UUID with last-write-wins conflicts — the contract a future offline NativePHP build syncs against
- **Tests**: `php artisan test` — 61 tests covering auth, CRUD, completion, social, sync, public pages, and admin access

## NativePHP (mobile)

[NativePHP for Mobile](https://nativephp.com/mobile) v4 (free, MIT since v3) is **installed and configured** for Android (`NATIVEPHP_APP_ID=com.florian.bucketlist`). iOS builds additionally require a Mac with Xcode.

```sh
php artisan native:run android    # build + install on a connected device/emulator
php artisan native:build android  # just build the APK
php artisan native:debug          # environment diagnostic
```

To run it you need an Android target: either plug in a phone with USB debugging enabled, or use the bundled emulator. Native plugins (Camera, Share, etc.) are free; Push Notifications and Geolocation are paid marketplace plugins — hooks described in `APP_IDEA.md` §3.

**Architecture note:** production mobile builds are thin clients — no user data is stored on the phone; everything lives on the central server and the app talks to `/api/v1` over HTTPS with a device token. See `APP_IDEA.md` §3b–3c for the full data-safety design.
