# TourlyYours Monolith Separation Playbook

## Overview

This playbook adapts the external split-monolith prompt into a TourlyYours-specific engineering guide. It is intended for future architecture work that separates the current Laravel monolith in `laravel/` into independently runnable `api/` and `web/` applications without changing business behavior.

Target structure:

```text
repo-root/
├── laravel/   # current monolith, source of truth before separation
├── OLD/       # untouched backup created during separation
├── api/       # extracted Laravel API backend
└── web/       # extracted standalone frontend
```

This document is not a generic reusable prompt. It is a repo-native playbook that must be followed against the actual TourlyYours codebase and its existing docs.

Reference inputs to preserve:

- `docs/WEB_SYSTEM_PLAN.md`
- `docs/mobile-api-handoff.md`
- `routes/web.php`
- `routes/api.php`
- `app/Http/Controllers/Api/V1/AuthController.php`
- `app/Http/Middleware/ForceJsonResponse.php`
- `bootstrap/app.php`

## Current Repo Reality

- The current application lives under `laravel/`, not at repo root.
- Backend stack is Laravel 13 on PHP 8.3 with Sanctum already installed.
- Default database connection is `pgsql`; local and hosted environments are expected to follow the existing Supabase/Postgres conventions in `.env`.
- The web UI is currently Blade-driven and Vite-powered, not a standalone React SPA.
- Session auth and token auth already coexist through Sanctum and `Api\V1\AuthController`.
- JSON API behavior is already partially established through `routes/api.php`, `ForceJsonResponse`, and `bootstrap/app.php`.
- Existing project docs already describe web scope and mobile API expectations; separation must preserve those contracts unless an explicit migration note says otherwise.

Known starting-point implications:

- `web/` extraction is conditional. The current frontend should not be treated as a drop-in SPA until the audit proves the Blade/Vite coupling can be removed safely.
- `api/` extraction should preserve current route behavior, auth posture, moderation flows, and recommendation logic before any refactor or cleanup.
- Static assets, uploaded media, and `/storage`-style URLs need an explicit hosting decision before frontend extraction begins.

## Preconditions And Decision Gate

Do not implement separation work until all of the following are complete.

### Preconditions

1. Read `composer.json`, `package.json`, `.env.example`, database config, Sanctum config, CORS config, session config, `bootstrap/app.php`, and both route files.
2. Read every controller under `app/Http/Controllers/` and classify each action as one of:
   - Blade view/render
   - redirect
   - JSON response
   - file/binary response
   - mixed behavior
3. Audit all middleware under `app/Http/Middleware/` with specific attention to:
   - auth/session behavior
   - role enforcement
   - JSON negotiation
   - headers/CORS behavior
4. Audit frontend coupling points in the current Blade/Vite web build:
   - Blade-injected data
   - `window.*` globals
   - direct route helpers or server-rendered form assumptions
   - asset paths under `public/`
   - file/media URLs
5. Produce an audit artifact before any mutation work starts.
   Recommended filename: `docs/separation-audit.md`.

### Mandatory Decision Gate

After the audit, record explicit yes/no decisions for these questions before continuing:

1. Can the current frontend be extracted directly into a standalone `web/` app, or is a staged Blade-to-SPA migration required first?
2. Does the existing Sanctum session + token model remain the target auth behavior for both extracted apps?
3. Will media and static assets continue to be served from the future `api/` origin, or will specific assets move to `web/`?
4. Are any current web routes so Blade-dependent that they must remain in the monolith until later phases?

If any answer is unclear, stop at the audit and document the blocker. Do not guess.

## Phase Plan

### Phase 0: Audit The Current Laravel Monolith

Work only inside `laravel/`. Do not change repo-tracked files yet.

- Inventory framework, runtime, and package versions from `composer.json`, `composer.lock`, and `package.json`.
- Catalog web routes and API routes, including middleware and effective response type.
- Catalog controller methods and classify whether each is web-only, API-ready, or mixed.
- Document the current auth model:
  - `auth` and `sanctum` guards
  - session behavior
  - stateful domain assumptions
  - token issuance paths
  - protected route groups
- Audit database usage and environmental assumptions with emphasis on:
  - `pgsql`/Supabase settings
  - queue/cache/session drivers
  - filesystem/media usage
- Audit the current Blade/Vite frontend to determine whether `web/` can be extracted directly.

Required output:

- `docs/separation-audit.md`
- decision-gate answers
- initial route/interface migration table

### Phase 1: Create An Untouched Backup

Create the separation workspace only after the audit is complete.

- Create `OLD/` at repo root as a full untouched backup of the current `laravel/` monolith state.
- Exclude transient dependencies and caches such as `vendor/`, `node_modules/`, logs, and compiled view artifacts unless explicitly needed for forensic comparison.
- Verify the backup by comparing expected top-level contents between `laravel/` and `OLD/`.
- Add `OLD/README.md` stating that the folder is an immutable backup created during separation.

Rules:

- No destructive edits before `OLD/` is verified.
- No further modifications inside `OLD/` after backup creation.

### Phase 2: Extract `api/` While Preserving Current API Behavior

Use `laravel/` as the source and create a dedicated `api/` application only after backup verification.

- Copy the backend application, preserving models, jobs, mail, notifications, services, providers, migrations, seeders, and tests.
- Keep existing Sanctum behavior and current API auth contracts unless the audit proves a required change.
- Preserve JSON enforcement already present through `ForceJsonResponse` and `bootstrap/app.php`; do not recreate it blindly if the extracted app already contains equivalent behavior.
- Move or duplicate only the delivery-layer pieces needed for API execution. Do not rewrite domain logic.
- Convert Blade/redirect controller actions to JSON only where the route is being promoted into the extracted API.
- Keep file downloads, exports, and other intentional non-HTML responses intact.
- Preserve current public/protected route posture. Do not wrap all routes in auth by default if they are public today.

Required checks before leaving this phase:

- `api` boots independently
- health check returns JSON
- protected unauthenticated routes return JSON `401`
- unknown API routes return JSON `404`
- existing auth endpoints preserve current request/response behavior

### Phase 3: Extract `web/` Only If The Audit Supports It

This phase is conditional. If the audit found deep Blade coupling, convert this phase into a staged migration plan instead of direct extraction.

If direct extraction is approved:

- Create `web/` as a standalone frontend application.
- Migrate only the frontend assets, scripts, and pages proven to be separable from Blade.
- Replace server-rendered assumptions with HTTP calls to `api/`.
- Preserve route intent and role-based UX, even if route paths change during extraction.
- Keep the current auth behavior aligned with the decision gate:
  - session-based SPA auth through Sanctum if approved
  - token-only flows only where explicitly required

If direct extraction is not approved:

- Document the staged migration slices needed before a true `web/` app can exist.
- Do not fabricate a fake SPA by copying Blade fragments into a new frontend shell.

### Phase 4: Clean Up Root Structure Only After Both Apps Are Proven

Root cleanup is the final structural step, not an early one.

- Remove or archive obsolete monolith files only after `api/` and `web/` are independently runnable.
- Keep repo metadata and docs intact.
- Update root-level docs and ignore rules so future contributors understand the new structure.
- Verify there are no accidental edits inside `OLD/`.

### Phase 5: Verification And Documentation Handoff

Complete full verification before declaring the split done.

- Export final API route listings.
- Run backend tests and any surviving frontend build/test checks.
- Manually verify key user flows for traveler, agency, and admin.
- Update `docs/separation-audit.md` with post-separation status and any known gaps.
- Add explicit follow-up items for anything deferred by the decision gate.

## Route / Interface Mapping Requirements

Maintain a migration table in `docs/separation-audit.md` from Phase 0 onward. Every route or interface moved during separation must have an entry.

Required columns:

| Current route / interface | Target route / interface | Auth requirement | Response type | Frontend caller or page dependency | Migration status |
|---|---|---|---|---|---|

Rules for this table:

- Include both `routes/web.php` and `routes/api.php` entries that are relevant to the split.
- Include auth endpoints and any aliases already documented in `docs/mobile-api-handoff.md`.
- Mark whether each entry stays public, stays protected, or changes auth mechanism while preserving the same access rules.
- Record whether the current response is Blade, JSON, redirect, file, or mixed.
- Name the consuming page, controller, or client when known.
- Keep statuses explicit, such as `unchanged`, `moved to api`, `moved to web`, `staged`, or `blocked`.

## Verification Checklist

Before final sign-off, confirm all of the following.

- The separation docs do not refer to XAMPP, MariaDB, or unresolved Laravel version detection as if they were current repo facts.
- The plan consistently treats `laravel/` as the current monolith root.
- The extracted backend preserves existing Sanctum auth behavior unless an audited decision changed it.
- No schema rewrites were performed as part of separation.
- Domain behavior for moderation, itinerary generation, recommendations, and role handling is unchanged.
- `OLD/` remains untouched after backup creation.
- `api/` returns JSON for API errors and data endpoints.
- `web/` is only declared complete if it no longer depends on Blade-only runtime assumptions.
- Existing documented mobile API contracts remain valid or are explicitly versioned and re-documented.

Minimum manual acceptance flows:

- traveler login/logout
- traveler itinerary create/edit/view
- traveler destination browse/review
- agency registration/profile/package flow
- admin moderation and verification screens
- at least one mobile-style token-auth request against the extracted API

## Risks Specific To TourlyYours

- The current UI is Blade-heavy, so direct frontend extraction may be more expensive than the generic split prompt assumes.
- `docs/mobile-api-handoff.md` already describes mobile API expectations; separation must preserve those interfaces or version them intentionally.
- Auth already exists in both session and token forms. Replacing it during extraction instead of preserving parity is a regression risk.
- Asset and media hosting decisions can break traveler and agency pages if `/public` or `/storage` assumptions are moved without a plan.
- Admin, traveler, and agency flows share one Laravel codebase today; extracting delivery layers without changing authorization behavior requires careful route-by-route mapping.

## Non-Goals And Constraints

- Do not rewrite the schema during separation.
- Do not change moderation policy, recommendation logic, itinerary generation rules, or role behavior as part of the split.
- Do not assume every Blade page should become React immediately.
- Do not remove or replace current auth behavior unless the audit proves parity and the decision gate explicitly approves it.
- Do not treat this playbook as authority over the codebase; when the code and the document disagree, update the document to match verified repo reality before proceeding.
