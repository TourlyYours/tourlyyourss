# API Backend

Laravel API-only backend for TourlyYours.

## Stack

- PHP 8.3+
- Laravel 13
- PostgreSQL / Supabase-compatible configuration
- JWT Bearer authentication
- L5 Swagger for OpenAPI docs

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan l5-swagger:generate
```

## Run

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

## Core URLs

- Health check: `http://127.0.0.1:8000/api/ping`
- Swagger UI: `http://127.0.0.1:8000/docs/api`
- OpenAPI JSON: `http://127.0.0.1:8000/docs/api.json`

## Auth

- `POST /api/v1/auth/register`
- `POST /api/v1/auth/login`
- `GET /api/v1/auth/me`
- `POST /api/v1/auth/logout`
- `POST /api/v1/auth/refresh`

All protected routes use `Authorization: Bearer <token>`.

## Extracted Modules

Traveler:

- destinations and reviews
- community itineraries
- agencies and contact referrals
- questionnaire
- itineraries
- reviews
- submission status

Agency:

- verification
- profile
- packages

Admin:

- dashboard
- moderation
- moderation overview
- agency verification
- user management
- reports/logs
