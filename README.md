# TourlyYours (Laravel)

TourlyYours is a Laravel-based travel planning and package management web app.

## Stack

- PHP 8.2+
- Laravel 13
- PostgreSQL (Supabase)
- Node.js + Vite + Tailwind CSS

## Local Setup

1. Install dependencies:
```bash
composer install
npm install
```
2. Create environment file:
```bash
cp .env.example .env
php artisan key:generate
```
3. Configure Supabase Postgres values in `.env`:
   - `DB_CONNECTION=pgsql`
   - `DB_HOST=db.<your-project-ref>.supabase.co`
   - `DB_PORT=5432`
   - `DB_DATABASE=postgres`
   - `DB_USERNAME=postgres`
   - `DB_PASSWORD=<your-supabase-db-password>`
   - `DB_SSLMODE=require`
4. Run migrations and seeders:
```bash
php artisan migrate --seed
```
5. Start the app:
```bash
php artisan serve
npm run dev
```

## Testing

```bash
php artisan test
```

## Collaboration Workflow

- `main` must always stay deployable.
- Do not commit directly to `main`.
- Every task goes to a feature branch and is merged by Pull Request.
- Keep PRs small and focused; include screenshots for UI changes.

### Branch Naming

- `feature/<short-topic>`
- `fix/<short-topic>`
- `chore/<short-topic>`

Example: `feature/traveler-itinerary-edit`

## Files That Must Not Be Committed

- `.env` and any local secrets
- `node_modules/` and `vendor/`
- temporary outputs such as `tmp_pdf_ui/`
- local caches/logs (`*.log`, `.phpunit.result.cache`)
