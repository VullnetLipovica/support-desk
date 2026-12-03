# Relay

Relay is a support desk for customer conversations. Customers can create tickets and follow replies; agents can prioritize, assign, and update tickets while keeping internal notes private.

## Screenshots

| Home | Agent ticket queue |
| --- | --- |
| ![Relay home page](screenshots/home.png) | ![Relay agent ticket queue](screenshots/dashboard.png) |

## Stack

Laravel 13, PHP 8.3+, Blade, SQLite, Tailwind CSS, and Vite.

## Run locally

Requirements: PHP 8.3+ with SQLite enabled, Composer, Node.js, and npm.

In PowerShell, from this project folder:

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
if (!(Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite | Out-Null }
php artisan migrate --seed
npm install
npm run build
php artisan serve --port=8001
```

Open `http://127.0.0.1:8001`. The seeded agent account is `agent@example.test`; the default demo password is `password`. These are for local testing only—change `DEMO_PASSWORD` before creating accounts for any public deployment.

Run the test suite with `php artisan test`.
