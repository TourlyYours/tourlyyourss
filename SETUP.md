# TourlyYours Setup (Supabase)

This guide is for running the system on a new Windows PC using Supabase (Postgres), not a local database server.

## 1. Install Prerequisites

- Git
- PHP 8.2+
- Composer
- Node.js 18+

## 2. Clone the Repository

```bash
git clone <your-repo-url>
cd tourlyyours\laravel
```

## 3. Create Environment File

```bash
copy .env.example .env
```

Update these DB values in `.env` using your Supabase project settings:

```env
DB_CONNECTION=pgsql
DB_HOST=db.<your-project-ref>.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=<your-supabase-db-password>
DB_SSLMODE=require
```

Notes:
- `<your-project-ref>` is the project reference in your Supabase URL.
- Use the database password you set when creating the Supabase project.

## 4. Install Dependencies and App Key

```bash
composer install
php artisan key:generate
php artisan config:clear
```

## 5. Run Migrations and Seeders on Supabase

```bash
php artisan migrate --seed
```

## 6. Install Frontend Dependencies

```bash
npm install
```

## 7. Run the App

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

## 8. URLs

- App: `http://127.0.0.1:8000`
- API Health: `http://127.0.0.1:8000/api/ping`

## 9. Demo Admin Login

- Email: `admin@tourlyyours.test`
- Password: `password`

If login fails, run:

```bash
php artisan db:seed
```
