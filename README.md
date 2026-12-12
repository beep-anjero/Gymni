# Gymni

A personal fitness companion built with Laravel. Gymni guides gym workouts, teaches equipment usage, records your performance, and tracks your progress — all in one private, single-user app.

## Features

- **Dashboard** — today's workout, current weight, weekly progress, and recent activity.
- **Weekly workout plan** — 5-day PPL × UL (Push, Pull, Legs, Upper, Lower), six exercises per lifting day, Saturday active recovery, and Sunday full rest.
- **Exercise library** — setup steps, instructions, breathing technique, common mistakes, and safety notes for the planned movements.
- **Active workout tracker** — log each set (weight × reps, or minutes/seconds for timed moves), undo mistakes, run a rest timer, and finish or discard sessions.
- **Workout history** — review every completed session in detail.
- **Progress** — log body weight and see strength gains per exercise (best vs. latest weight).

## Tech stack

- **Backend:** Laravel 12, PHP 8.2+
- **Database:** MySQL (or MariaDB)
- **Frontend:** Blade templates, Tailwind CSS, Alpine.js
- **Auth:** Laravel Breeze (Blade stack) — registration is disabled; this is a single-user app

## Requirements

- PHP 8.2 or newer
- Composer 2.x
- MySQL 5.7+ or MariaDB 10.x
- Node.js 18+ and npm

## Local setup

1. **Clone the repository**

   ```bash
   git clone https://github.com/beep-anjero/Gymni.git
   cd Gymni
   ```

2. **Install PHP dependencies**

   ```bash
   composer install
   ```

3. **Create your environment file**

   ```bash
   cp .env.example .env
   ```

   On Windows (Command Prompt):

   ```cmd
   copy .env.example .env
   ```

4. **Generate the application key**

   ```bash
   php artisan key:generate
   ```

5. **Create a MySQL database** named `fittrack` (or any name you prefer).

6. **Configure the database connection** in `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fittrack
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. **Run migrations and seed data**

   ```bash
   php artisan migrate --seed
   ```

   This creates the tables plus the 7-day workout plan, the exercise library, and your login account.

8. **Install and build front-end assets**

   ```bash
   npm install
   npm run build
   ```

   For live reloading while developing, use `npm run dev` instead of `npm run build`.

9. **Start the server**

   ```bash
   php artisan serve
   ```

   Open http://127.0.0.1:8000 in your browser.

## Default login

| Email                  | Password   |
| ---------------------- | ---------- |
| `anjelo@gymni.local` | `password` |

Change your password after logging in: **Settings → Profile**.

## Configuration notes

- **Timezone:** defaults to `Asia/Manila` via `APP_TIMEZONE` in `.env`. Change it to match your location.
- **Registration:** disabled by design (single-user app). To add a new user, create one with `php artisan tinker` or a seeder.
- **Email:** set to the `log` mailer by default (no SMTP needed). Password-reset emails are written to `storage/logs/laravel.log`.

## Running tests

```bash
php artisan test
```

## Deployment

Gymni is prepared for standard Laravel production hosting (MySQL, HTTPS, environment variables). Production settings are already templated in `.env.example`. Deployment steps are provided on request.
