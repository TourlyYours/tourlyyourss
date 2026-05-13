# Mobile API Handoff

Base URL (local): `http://127.0.0.1:8000`

API version prefix: `/api/v1`

Health check:

- Method: `GET`
- URL: `/api/ping`

## Authentication

This API uses Laravel Sanctum personal access tokens (Bearer token) for mobile.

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

For agencies add `role: "travel_agency"` and `agency_name`.

`device_name` is optional. If sent, response includes token.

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

`device_name` is optional. If sent, response includes token.

### Current User

- Method: `GET`
- URL: `/api/v1/auth/me`
- Auth: required

### Logout

- Method: `POST`
- URL: `/api/v1/auth/logout`
- Auth: required

Revokes current token (if using Bearer token).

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
