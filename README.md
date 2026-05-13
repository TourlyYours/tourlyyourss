# TourlyYours

TourlyYours is now split into two primary applications:

- [api/](C:/VSCODE/tourlyyours/api/README.md): Laravel 13 JWT API backend
- [web/](C:/VSCODE/tourlyyours/web/README.md): React + Vite web client

The old Blade monolith is retained in `laravel/` as an archived transition reference only. It is no longer the primary runtime target for new web or mobile integration work.

## Current Architecture

- `api/`
  - JSON-first Laravel backend
  - JWT Bearer auth for web and mobile
  - Swagger UI at `/docs/api`
- `web/`
  - React + TypeScript SPA
  - consumes `api/` over HTTP
- `OLD/`
  - untouched backup snapshot of the original monolith
- `laravel/`
  - archived source/reference during migration cleanup

## Local Development

### Backend

```bash
cd api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan l5-swagger:generate
php artisan serve --host=127.0.0.1 --port=8000
```

### Frontend

```bash
cd web
npm install
cp .env.example .env
npm run dev
```

## Core URLs

- API health: `http://127.0.0.1:8000/api/ping`
- Swagger UI: `http://127.0.0.1:8000/docs/api`
- Swagger JSON: `http://127.0.0.1:8000/docs/api.json`
- Web app: `http://127.0.0.1:5173`

## Status

Implemented in the extracted stack:

- auth
- traveler destinations, reviews, community itineraries, agencies, questionnaire, itineraries, submission tracking
- agency verification, profile, packages
- admin dashboard, moderation, agency verification, user management, reports/logs

Still deferred:

- removing archived Blade monolith code from `laravel/`
- exhaustive field-level OpenAPI annotations across every extracted endpoint
