# Mobile API Handoff

Base URL (local): `http://127.0.0.1:8000`

API version prefix: `/api/v1`

Health check:

- Method: `GET`
- URL: `/api/ping`
- Response includes: `status`, `timestamp`, `version`

## Authentication

This API supports both auth modes:

- Mobile token auth (Laravel Sanctum personal access token / Bearer token)
- Stateful session auth (when `device_name` is not sent on login/register)

For mobile clients, use Bearer tokens.

Include header on protected routes:

`Authorization: Bearer <token>`

Auth endpoints are throttled: `5 requests per minute`.

## Endpoints

### Register

- Method: `POST`
- URL: `/api/v1/auth/register`
- Body:

```json
{
  "name": "Jane Doe",
  "email": "jane@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "device_name": "android-jane",
  "role": "traveler"
}
```

Validation notes:

- `name`: required, string, max 255
- `email`: required, valid email, unique, max 255
- `password`: required, confirmed, min 8
- `device_name`: optional, string, max 100
- `role`: optional, one of `traveler` or `travel_agency`; defaults to `traveler`
- `agency_name`: required when `role` is `travel_agency`

Behavior:

- If `device_name` is sent: returns `201` with `token`, `token_type`, and `user`
- If `device_name` is omitted: creates session auth and returns `201` with `user`

### Login

- Method: `POST`
- URL: `/api/v1/auth/login`
- Body:

```json
{
  "email": "jane@example.com",
  "password": "password123",
  "device_name": "android-jane"
}
```

Validation notes:

- `email`: required, valid email
- `password`: required
- `device_name`: optional, string, max 100

Behavior:

- Invalid credentials return validation error on `email`
- User must have `account_status = active`; otherwise returns `403` with message
- If `device_name` is sent: returns `200` with `token`, `token_type`, and `user`
- If `device_name` is omitted: creates session auth and returns `200` with `user`

### Current User

- Method: `GET`
- URL: `/api/v1/auth/me`
- Auth: required (`auth:sanctum`)
- Response: `{ "user": { ... } }`

### Current User (Alias)

- Method: `GET`
- URL: `/api/v1/user`
- Auth: required (`auth:sanctum`)
- Response: `{ "user": { ... } }`

### Logout

- Method: `POST`
- URL: `/api/v1/auth/logout`
- Auth: required (`auth:sanctum`)

Behavior:

- Revokes current Bearer token if present
- Also logs out and invalidates session if using session auth

## Local Run

1. `php artisan migrate`
2. `php artisan config:clear`
3. `php artisan serve`

## Sample cURL

```bash
curl http://127.0.0.1:8000/api/ping
```

```bash
curl -X POST http://127.0.0.1:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"jane@example.com\",\"password\":\"password123\",\"device_name\":\"android-jane\"}"
```
a