# Separation Audit

Date: 2026-04-26

## Baseline

- Current monolith root: `laravel/`
- Laravel constraint: `^13.0`
- Laravel lockfile package detected: `laravel/framework` present in `composer.lock`
- PHP requirement: `^8.3`
- Current API auth: Laravel Sanctum with mixed session + Bearer token behavior
- Current API docs: Scramble at `/docs/api` and `/docs/api.json`
- Current database defaults: PostgreSQL / Supabase-style configuration
- Current frontend shape: Blade-rendered pages with Vite, Alpine, ApexCharts, and Tailwind; not a React SPA

### Baseline checks run before mutation

- `php artisan route:list`: passed
- `php artisan test`: 42 passed, 1 failed
- OpenAPI docs endpoint: `/docs/api.json` returned valid OpenAPI 3.1 JSON
- Existing API auth endpoints: present and documented

### Pre-existing failure

- `Tests\Feature\Auth\AuthenticationTest::users_can_logout`
- Current app redirects logout to `/login`
- Test still expects redirect to `/`
- This is a pre-existing mismatch and should not be attributed to separation work

## Runtime And Package Inventory

### Composer packages

Required:

- `php: ^8.3`
- `dedoc/scramble: ^0.13.20`
- `laravel/framework: ^13.0`
- `laravel/sanctum: ^4.0`
- `laravel/tinker: ^3.0`

Dev:

- `fakerphp/faker: ^1.23`
- `laravel/breeze: ^2.4`
- `laravel/pail: ^1.2.5`
- `laravel/pint: ^1.27`
- `laravel/sail: *`
- `mockery/mockery: ^1.6`
- `nunomaduro/collision: ^8.6`
- `phpunit/phpunit: ^12.5.12`

### Frontend packages

Dependencies:

- `apexcharts: ^5.10.4`

Dev dependencies:

- `@tailwindcss/forms: ^0.5.2`
- `@tailwindcss/vite: ^4.0.0`
- `alpinejs: ^3.4.2`
- `autoprefixer: ^10.4.2`
- `axios: >=1.11.0 <=1.14.0`
- `concurrently: ^9.0.1`
- `laravel-vite-plugin: ^3.0.0`
- `postcss: ^8.4.31`
- `tailwindcss: ^3.1.0`
- `vite: ^8.0.0`

## Route Inventory

### Existing API routes

| Method | URI | Handler | Auth | Response |
|---|---|---|---|---|
| `GET` | `/api/ping` | `Api\V1\SystemController@ping` | public | JSON |
| `POST` | `/api/v1/auth/register` | `Api\V1\AuthController@register` | public + throttle | JSON |
| `POST` | `/api/v1/auth/login` | `Api\V1\AuthController@login` | public + throttle | JSON |
| `GET` | `/api/v1/auth/me` | `Api\V1\AuthController@me` | `auth:sanctum` | JSON |
| `POST` | `/api/v1/auth/logout` | `Api\V1\AuthController@logout` | `auth:sanctum` | JSON |
| `GET` | `/api/v1/user` | route closure | `auth:sanctum` | JSON |

### Existing web route groups

| Group | Prefix | Middleware | Response shape |
|---|---|---|---|
| Root / dashboard | `/`, `/dashboard` | none / `auth` | Blade or redirect |
| Breeze auth | `/login`, `/register`, password routes | `guest` or `auth` | Blade + redirect |
| Traveler area | `/traveler/*` | `auth`, `role:traveler` | Blade + redirect |
| Agency area | `/agency/*` | `auth`, `role:travel_agency` | Blade + redirect |
| Admin area | `/admin/*` | `auth`, `role:admin` | Blade + redirect |
| Docs | `/docs/api`, `/docs/api.json` | local docs middleware | HTML UI / JSON |

### Web route migration intent

| Current route / interface | Target route / interface | Auth requirement | Response type | Frontend/page dependency | Migration status |
|---|---|---|---|---|---|
| `/api/ping` | `/api/ping` | public | JSON | system health, mobile handoff | unchanged |
| `/api/v1/auth/register` | `/api/v1/auth/register` | public + throttle | JSON | web auth, mobile auth | changed to JWT response contract |
| `/api/v1/auth/login` | `/api/v1/auth/login` | public + throttle | JSON | web auth, mobile auth | changed to JWT response contract |
| `/api/v1/auth/me` | `/api/v1/auth/me` | protected | JSON | authenticated bootstrap | move from Sanctum to JWT |
| `/api/v1/auth/logout` | `/api/v1/auth/logout` | protected | JSON | web auth, mobile auth | move from Sanctum to JWT |
| `/api/v1/user` | `/api/v1/user` | protected | JSON | alias consumer unknown | keep temporarily |
| `/traveler/dashboard` | future `/api/v1/traveler/dashboard` + React page | traveler | Blade | `traveler.dashboard` | staged |
| `/traveler/destinations*` | future traveler destination API + React pages | traveler | Blade | destination browse/detail/review | staged |
| `/traveler/community-itineraries*` | future community itinerary API + React pages | traveler | Blade | itinerary discovery/save | staged |
| `/traveler/itineraries*` | future itinerary CRUD API + React pages | traveler | Blade | itinerary create/edit/show | staged |
| `/traveler/questionnaire*` | future questionnaire API + React pages | traveler | Blade | onboarding gate | staged |
| `/traveler/profile` | future profile API + React page | traveler | Blade | traveler profile | staged |
| `/agency/dashboard` | future `/api/v1/agency/dashboard` + React page | agency | Blade | agency analytics | staged |
| `/agency/registration` | future agency verification API + React page | agency | Blade | verification workflow | staged |
| `/agency/packages*` | future package CRUD API + React pages | agency | Blade | package management | staged |
| `/agency/profile` | future agency profile API + React page | agency | Blade | agency profile | staged |
| `/admin/dashboard` | future `/api/v1/admin/dashboard` + React page | admin | Blade | admin dashboard | staged |
| `/admin/moderation/*` | future moderation APIs + React pages | admin | Blade | destination/itinerary/package moderation | staged |
| `/admin/agency-verification*` | future verification APIs + React pages | admin | Blade | agency review | staged |
| `/admin/user-management*` | future user admin APIs + React pages | admin | Blade | user moderation | staged |
| `/admin/reports-logs` | future admin reports API + React page | admin | Blade | reports/logs | staged |

## Controller Classification

### JSON-ready controllers

- `App\Http\Controllers\Api\V1\AuthController`
- `App\Http\Controllers\Api\V1\SystemController`

### Blade / redirect controllers

- `ProfileController`
- `Traveler\DashboardController`
- `Traveler\AgencyController`
- `Traveler\CommunityItineraryController`
- `Traveler\DestinationController`
- `Traveler\ItineraryController`
- `Traveler\SubmissionController`
- `Traveler\ReviewController`
- `Traveler\QuestionnaireController`
- `Traveler\ProfileController`
- `Agency\DashboardController`
- `Agency\PackageController`
- `Agency\ProfileController`
- `Agency\VerificationController`
- `Admin\DashboardController`
- `Admin\ModerationController`
- `Admin\AdminPanelController`
- Breeze auth controllers under `App\Http\Controllers\Auth\*`

### Coupled behaviors that must be redesigned for API extraction

- `EnsureUserHasRole` redirects incomplete travelers to `traveler.questionnaire.edit`
- Web auth controllers rely on redirect-based flow and Blade views
- Several controllers return `back()->with(...)` flash state
- Traveler, agency, and admin dashboards build view-specific arrays for Blade charts/cards

## Middleware And Auth

### Middleware inventory

- `ForceJsonResponse`
  - Prepends `Accept: application/json` for API requests
- `EnsureUserHasRole`
  - Enforces traveler / agency / admin role access
  - Redirects incomplete traveler profiles to questionnaire screen
- `NavDebugLogger`
  - Logs traveler web GET navigation; diagnostic only

### Auth and exception stack

- `bootstrap/app.php`
  - `ForceJsonResponse` prepended to API middleware
  - `statefulApi()` enabled
  - `role` alias mapped to `EnsureUserHasRole`
  - JSON exceptions enabled when request path is `api/*` or request expects JSON
- `config/auth.php`
  - default guard is `web`
  - only explicit guard configured is session-based `web`
- `config/sanctum.php`
  - stateful domains configured for local SPA/cookie flows
  - Sanctum checks `web` guard before Bearer token fallback
- `config/cors.php`
  - allows `api/*` and `sanctum/csrf-cookie`
  - `supports_credentials` is enabled

### Current auth behavior

- API login/register support:
  - session auth when no `device_name`
  - Bearer token issuance when `device_name` is provided
- API protected routes use `auth:sanctum`
- Web auth uses Breeze-style session auth and Blade redirects
- Mobile handoff doc already documents Bearer token usage

## Database, Storage, And Jobs

### Migrations / tables

- `users`
- `cache`
- `jobs`
- `personal_access_tokens`
- `traveler_profiles`
- `agency_profiles`
- `destinations`
- `destination_reviews`
- `itineraries`
- `itinerary_days`
- `itinerary_stops`
- `agency_packages`
- `referrals`
- `agency_package_histories`
- agency profile verification fields migration
- destination review foreign key migration

### Current environment assumptions

- `.env.example` defaults to `pgsql` and Supabase host values
- local `.env` also uses `pgsql`
- session/cache can vary by environment:
  - `.env.example`: database-backed session/cache
  - local `.env`: file-backed session/cache
- queue driver is `database`
- filesystem disk is `local`

### Storage / file handling

- route list exposes `storage/{path}` local filesystem routes via Laravel filesystem provider
- no dedicated API file upload endpoints are present yet

## Frontend Coupling Audit

### Actual frontend shape

- Blade templates under `resources/views`
- single Vite JS entrypoint: `resources/js/app.js`
- no React source tree under `resources/js` or `resources/ts`
- JS responsibilities are limited to:
  - Alpine bootstrap
  - ApexCharts rendering for dashboard/chart pages

### Frontend-specific packages and conventions

- Tailwind CSS
- Alpine.js
- ApexCharts
- Laravel Vite plugin
- no React Router
- no `createRoot`, `tsx`, or SPA mount point

### Blade coupling points

- Route helpers used in redirects and views
- flash session state via `with('status', ...)`
- role-gated layouts/navigation
- questionnaire completion redirect in middleware
- chart data passed from controllers directly into Blade markup and consumed by JS through `data-*` attributes

## API Documentation State

- Documentation package: Scramble
- UI path: `/docs/api`
- JSON path: `/docs/api.json`
- OpenAPI baseline verified before mutation
- Current security scheme is bearer in generated OpenAPI
- Current descriptions still describe Sanctum-based auth

## Risks And Concerns

- The current frontend is not directly extractable into `web/` as a simple file move; it requires a full React rewrite from Blade flows.
- Traveler onboarding currently depends on redirect semantics in middleware; extracted API routes will need JSON `403` or domain-specific onboarding responses instead.
- Existing API auth contract mixes session and token behavior. Moving to JWT-only changes browser auth semantics and documentation.
- `personal_access_tokens` migration becomes obsolete after JWT conversion but should remain untouched because schema rewrites are out of scope.
- Admin, agency, and traveler dashboards are currently view-shaped, not API-resource-shaped.
- Current docs and tests are coupled to Scramble and Sanctum; both need to be replaced carefully in `api/`.
- Root is not a git repository in the current workspace, so there is no local commit/checkpoint safety net during the split.

## Decision Summary For Implementation

- Proceed with `OLD/` backup of the current `laravel/` monolith only.
- Extract a new `api/` app from `laravel/` first and preserve JSON behavior.
- Replace API auth in extracted `api/` with JWT-only auth.
- Replace Scramble in extracted `api/` with `darkaonline/l5-swagger`.
- Create `web/` as a fresh React + Vite + TypeScript app and rebuild the Blade flows against the extracted API.

## Post-Separation Status

Date: 2026-04-26

### API (`api/`)

- Extracted from `laravel/` into a standalone Laravel 13 app
- JSON-only root/web behavior applied
- JWT Bearer auth implemented for `register`, `login`, `me`, `logout`, and `refresh`
- Swagger UI available at `/docs/api`
- OpenAPI JSON available at `/docs/api.json`
- Role dashboard endpoints added:
  - `/api/v1/admin/dashboard`
  - `/api/v1/agency/dashboard`
  - `/api/v1/traveler/dashboard`
- `php artisan test`: passing in extracted `api/`
- Runtime smoke checks passed for:
  - `/api/ping`
  - unauthenticated `401` at `/api/v1/auth/me`
  - JSON `404` on missing API routes
  - `/docs/api.json`

### Web (`web/`)

- Fresh Vite + React + TypeScript frontend created
- JWT login/register/bootstrap flow implemented
- Role-protected routes implemented for:
  - `/traveler/destinations`
  - `/traveler/community-itineraries`
  - `/traveler/agencies`
  - `/traveler/dashboard`
  - `/traveler/questionnaire`
  - `/traveler/itineraries`
  - `/traveler/reviews`
  - `/traveler/submission-status`
  - `/agency/dashboard`
  - `/agency/verification`
  - `/agency/profile`
  - `/agency/packages`
  - `/admin/dashboard`
  - `/admin/moderate-content`
  - `/admin/moderation`
  - `/admin/agency-verification`
  - `/admin/user-management`
  - `/admin/reports-logs`
  - `/profile`
- Frontend builds successfully with `npm run build`

### Completed extracted flows

- Traveler questionnaire API + React page
- Traveler itinerary CRUD API + React workspace
- Traveler destination discovery/detail/review API + React workspace
- Traveler community itinerary discovery/save API + React workspace
- Traveler agency discovery/contact API + React workspace
- Traveler reviews API + React page
- Traveler submission status API + React page
- Shared account profile API + React page
- Agency verification API + React page
- Agency profile API + React page
- Agency package CRUD API + React workspace
- Admin moderation overview API + React page
- Admin agency verification API + React workspace
- Admin user management API + React page
- Admin reports/logs API + React page
- Admin moderation APIs + React moderation console
- Additional API coverage added for the extracted workflows

### Still intentionally deferred

- Exhaustive Swagger annotations for every extracted endpoint are still lighter than the full API surface
- Root cleanup phase has not been executed yet; `laravel/` remains available as the source monolith during transition
