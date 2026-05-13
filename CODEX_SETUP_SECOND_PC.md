# Second-PC Codex Setup Guide

This guide is for cloning and running this repository on another Windows PC with the least possible code churn.

The active stack is:

- `api/` = active Laravel backend
- `web/` = active React frontend
- `laravel/` = archived reference code, not the default runtime target

If you want Codex to help on the second PC, keep it pointed at `api/` and `web/` unless you explicitly need archived monolith reference code.

## 1. Prevent Code Churn Before Cloning

The most likely reason your earlier clone appeared to "change so much code" is Git line-ending normalization on Windows.

Current repo facts:

- this machine currently reports `git config --get core.autocrlf` as `true`
- `laravel/.gitattributes` enforces `eol=lf`
- the repo root does not currently have a root `.gitattributes`

That combination can create noisy diffs if Windows tools re-save files or normalize line endings differently.

Before cloning on the other PC, run:

```powershell
git config --global core.autocrlf false
```

Then clone the repo:

```powershell
git clone <your-repo-url>
cd tourlyyours
```

Immediately verify the clone is clean before installing anything:

```powershell
git status
```

Expected result: no tracked file changes.

Important rules:

- Do not run setup commands inside `laravel/` unless you intentionally want the archived monolith.
- Do not bulk-save files in VS Code before checking `git status`.
- Do not run formatters or auto-fix tools unless you actually intend to change code.
- `.env` files are local-only and ignored by Git, so those are expected local changes.

## 2. Required Tools for Windows

Install these on the second PC before touching app setup:

- Git
- PHP 8.3+
- Composer
- Node.js 18+

Recommended quick version check:

```powershell
git --version
php -v
composer --version
node -v
npm -v
```

## 3. Repo Architecture to Use

Use these folders:

- `api/` for the backend
- `web/` for the frontend

Do not use these for normal second-PC setup:

- `laravel/SETUP.md`
- `laravel/composer setup`
- monolith-first instructions in `laravel/` unless you explicitly need archived reference behavior

## 4. Backend Setup (`api/`)

Open a terminal at the repo root and run:

```powershell
cd api
copy .env.example .env
```

Edit `api/.env` and fill in your real Supabase/Postgres values. The committed example expects:

```env
APP_URL=http://localhost:8000
CORS_ALLOWED_ORIGINS=http://localhost:5173

DB_CONNECTION=pgsql
DB_HOST=db.YOUR_PROJECT_REF.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=YOUR_SUPABASE_DB_PASSWORD
DB_SSLMODE=require
```

Then install and initialize the backend:

```powershell
composer install
php artisan key:generate
php artisan migrate --seed
php artisan l5-swagger:generate
php artisan serve --host=127.0.0.1 --port=8000
```

Notes:

- `php artisan migrate --seed` uses the committed default seed path.
- `php artisan l5-swagger:generate` builds the API docs JSON used by Swagger UI.

## 5. Seed Data Included

The default backend seed for this repo is already committed.

Current seed flow:

- `api/database/seeders/DatabaseSeeder.php`
- that file currently calls `ConvertedDemoDataSeeder`

At a high level, the seeded dataset creates:

- an admin account
- fixed traveler and agency login accounts
- additional demo travelers
- demo agencies
- demo destinations
- demo packages
- demo itineraries
- demo referrals

Known seeded demo credentials from the committed seeder:

- Admin: `admin@tourlyyours.test` / `password`
- Traveler: `traveler@tourlyyours.test` / `password`
- Agency: `agency@tourlyyours.test` / `password`

This guide documents the committed repo seeders only. It does not export the exact current live database contents from your existing PC.

## 6. Frontend Setup (`web/`)

Open a second terminal at the repo root and run:

```powershell
cd web
copy .env.example .env
```

Confirm `web/.env` contains:

```env
VITE_API_BASE_URL=http://localhost:8000
```

Then install and run the frontend:

```powershell
npm install
npm run dev
```

## 7. Expected URLs

After both apps are running:

- API health: `http://127.0.0.1:8000/api/ping`
- Swagger UI: `http://127.0.0.1:8000/docs/api`
- Swagger JSON: `http://127.0.0.1:8000/docs/api.json`
- Web app: `http://127.0.0.1:5173`

## 8. Safe Verification Checklist

Use this order on the second PC:

1. Run `git status` right after clone.
2. Set up `api/` only.
3. Run `git status` again.
4. Set up `web/` only.
5. Run `git status` again.
6. Confirm only ignored local files like `.env` were added or changed.

If you suddenly see many tracked file changes:

- stop before committing
- check line endings first
- check whether VS Code auto-formatted or re-saved files
- check whether you accidentally ran commands in `laravel/`

## 9. Codex Instructions for the Second PC

If Codex is helping with setup on the second PC, follow these rules:

- treat `api/` and `web/` as the active apps
- do not use `laravel/` as the default runtime target
- prefer read-only inspection first if the repo appears dirty after clone
- run `git status` before and after setup steps
- do not rewrite files just to "fix" formatting or line endings
- use the committed seed path in `api/database/seeders/DatabaseSeeder.php`

This keeps the second machine aligned with the current repo while minimizing accidental diffs.
