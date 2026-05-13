# Code Review Checklist

This is the comprehensive checklist applied during code review mode. Items are ordered by severity — production-breaking issues first, style last.

## Table of Contents
1. [Critical: Production Safety](#critical-production-safety)
2. [High: Security](#high-security)
3. [High: Performance](#high-performance)
4. [Medium: Reliability](#medium-reliability)
5. [Medium: Maintainability](#medium-maintainability)
6. [Low: Developer Experience](#low-developer-experience)

---

## Critical: Production Safety

- **Unhandled exceptions** in request paths — every controller/endpoint must have proper exception handling or rely on Laravel's exception handler (`app/Exceptions/Handler.php`) being configured to catch and log unexpected errors
- **Race conditions** — concurrent writes to the same row without `lockForUpdate()` or optimistic locking; shared state modified without synchronization
- **Data loss vectors** — destructive operations without confirmation, `CASCADE` deletes that could wipe related data unexpectedly, missing soft deletes on important models
- **Resource leaks** — database connections not returned to pool, file handles not closed, queue jobs that hang indefinitely (missing `timeout` and `tries` configuration)
- **Migration safety** — migrations that lock tables on MySQL/PostgreSQL (adding NOT NULL column without default, creating indexes on large tables without `algorithm: 'INPLACE'`), migrations that are irreversible without a `down()` method
- **Secrets exposure** — API keys, passwords, tokens in code, logs, error messages, or version control; `.env` file committed to git
- **Mass assignment** — models without `$fillable` or `$guarded`, allowing attackers to set arbitrary database columns via request input

## High: Security

- **SQL injection** — raw queries with string interpolation (`DB::raw("WHERE id = $id")`) instead of parameter binding (`DB::raw("WHERE id = ?", [$id])`)
- **XSS** — user input rendered without escaping in Blade templates (`{!! $userInput !!}` instead of `{{ $userInput }}`); React: `dangerouslySetInnerHTML` on user content
- **Authentication gaps** — routes missing `auth` middleware; API endpoints without Sanctum/Passport guards
- **Authorization gaps** — user A can access user B's data because the query isn't scoped to the authenticated user; missing Policy checks on resource operations
- **CSRF** — forms without `@csrf` directive; API endpoints that should be stateless but use session-based CSRF
- **CORS** — overly permissive origins (`*` in production); credentials mode mismatches in `config/cors.php`
- **Input validation** — accepting unvalidated input; not using Form Requests for complex validation; missing file upload validation (type, size)
- **Dependency vulnerabilities** — known CVEs in Composer or npm packages; outdated Laravel version with known security patches

## High: Performance

- **N+1 queries** — iterating over an Eloquent collection and accessing related models without eager loading via `with()`, `load()`, or `loadMissing()`
- **Missing indexes** — columns used in `where()`, `orderBy()`, or `JOIN` clauses without database indexes; compound queries missing composite indexes
- **Unbounded queries** — `Model::all()` without pagination or `limit()` on tables that could grow large
- **Expensive operations in loops** — API calls, file I/O, or heavy computation inside `foreach`; dispatching individual queue jobs instead of batching
- **Frontend bundle size** — importing entire libraries when only one function is needed (`import _ from 'lodash'` vs `import debounce from 'lodash/debounce'`)
- **Unnecessary re-renders** — React components re-rendering on every parent render due to missing `useMemo`/`useCallback` on expensive computations or callbacks passed as props
- **Missing caching** — repeated identical expensive queries or API calls that could be cached with `Cache::remember()`; not using Laravel's query cache or model caching

## Medium: Reliability

- **Error messages** — generic "Something went wrong" instead of actionable messages; missing error context in logs (which user, which record, what operation); not using Laravel's contextual logging
- **Retry logic** — non-idempotent operations being retried; queue jobs missing `$backoff` property; no `failed()` method for handling permanent failures
- **Timeout handling** — external API calls without timeout (Guzzle/HTTP client default is infinite); queue jobs without `$timeout` property
- **Graceful degradation** — feature breaks completely when a non-critical dependency is down (e.g., cache miss shouldn't 500; use `Cache::get()` with fallback)
- **Transaction boundaries** — multiple related writes not wrapped in `DB::transaction()`; transactions that are too broad (holding locks longer than necessary)

## Medium: Maintainability

- **Function/method length** — methods over 30 lines are a smell; over 50 lines almost always need splitting
- **Single responsibility** — controllers doing business logic instead of delegating to services; models with business logic that belongs in a service layer
- **Naming clarity** — variable/method names that require reading the implementation to understand; abbreviations that aren't universally known
- **Dead code** — commented-out code blocks, unused imports/use statements, methods that are never called, unused route definitions
- **Hardcoded values** — magic numbers, hardcoded URLs, environment-specific values not in `.env` or config files
- **Missing type declarations** — public method signatures without PHP type declarations and return types; missing TypeScript types on React component props and API responses
- **Inconsistent patterns** — using different approaches for the same problem in different parts of the codebase (e.g., some controllers use Form Requests, others inline validation)

## Low: Developer Experience

- **Missing PHPDoc** — public APIs, complex business logic, and non-obvious algorithms without documentation; missing `@throws` annotations
- **Test coverage gaps** — critical business logic without tests; tests that test framework behavior instead of application logic
- **Onboarding friction** — could a new team member understand this code in 5 minutes? Are there implicit assumptions that should be documented?
- **TODO debt** — TODOs without issue tracker references; TODOs that have been there for months
- **Import/use organization** — inconsistent ordering of `use` statements; mixing class imports with function/constant imports without grouping
- **Artisan commands** — missing descriptions, missing argument validation, no progress bars for long-running commands
