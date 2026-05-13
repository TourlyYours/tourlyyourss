# Mobile API Handoff

Base URL (local): `http://127.0.0.1:8000`

API version prefix: `/api/v1`

## Source Of Truth

Use `api/` as the backend source of truth for all new mobile integration work.

The old `laravel/` monolith is archived reference material only and should not be used as the active mobile backend contract.

## Authentication

The extracted API uses JWT Bearer authentication for both web and mobile clients.

Protected requests must include:

`Authorization: Bearer <token>`

Public auth endpoints:

- `POST /api/v1/auth/register`
- `POST /api/v1/auth/login`

Protected auth endpoints:

- `GET /api/v1/auth/me`
- `POST /api/v1/auth/refresh`
- `POST /api/v1/auth/logout`

Auth throttles:

- `POST /api/v1/auth/register`: `5 requests per minute`
- `POST /api/v1/auth/login`: `5 requests per minute`
- `POST /api/v1/auth/refresh`: `30 requests per minute`

### Register

- Method: `POST`
- URL: `/api/v1/auth/register`
- Auth: public
- Response: `201`

Expected request body:

```json
{
  "name": "Traveler User",
  "email": "traveler@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "device_name": "ios-iphone-15",
  "role": "traveler"
}
```

Agency registration may also send:

```json
{
  "role": "travel_agency",
  "agency_name": "Northstar Travel Co."
}
```

Response shape:

```json
{
  "message": "Registration successful.",
  "token": "<jwt>",
  "token_type": "Bearer",
  "expires_in": 3600,
  "user": {}
}
```

### Login

- Method: `POST`
- URL: `/api/v1/auth/login`
- Auth: public
- Response: `200`

Expected request body:

```json
{
  "email": "traveler@example.com",
  "password": "password123",
  "device_name": "android-pixel-9"
}
```

Response shape:

```json
{
  "message": "Login successful.",
  "token": "<jwt>",
  "token_type": "Bearer",
  "expires_in": 3600,
  "user": {}
}
```

### Current user

- Method: `GET`
- URL: `/api/v1/auth/me`
- Auth: required
- Response: `200`

Response shape:

```json
{
  "user": {}
}
```

### Refresh token

- Method: `POST`
- URL: `/api/v1/auth/refresh`
- Auth: required
- Response: `200`

Response shape:

```json
{
  "message": "Token refreshed successfully.",
  "token": "<jwt>",
  "token_type": "Bearer",
  "expires_in": 3600
}
```

### Logout

- Method: `POST`
- URL: `/api/v1/auth/logout`
- Auth: required
- Response: `200`

Response shape:

```json
{
  "message": "Logged out successfully."
}
```

## Shared Authenticated Endpoints

These routes are protected by JWT and are available after login regardless of role:

- `GET /api/v1/profile`
- `PATCH /api/v1/profile`
- `DELETE /api/v1/profile`

## Mobile-Consumable Endpoint Groups

All routes below are protected by JWT and role middleware in `api/routes/api.php`.

### Traveler

- `GET /api/v1/traveler/dashboard`
- `GET /api/v1/traveler/questionnaire`
- `PUT /api/v1/traveler/questionnaire`
- `GET /api/v1/traveler/destinations`
- `GET /api/v1/traveler/destinations/{destination}`
- `POST /api/v1/traveler/destinations/{destination}/reviews`
- `GET /api/v1/traveler/community-itineraries`
- `GET /api/v1/traveler/community-itineraries/{itinerary}`
- `POST /api/v1/traveler/community-itineraries/{itinerary}/save`
- `GET /api/v1/traveler/agencies`
- `GET /api/v1/traveler/agencies/{agencyProfile}`
- `POST /api/v1/traveler/agencies/{agencyProfile}/contact`
- `GET /api/v1/traveler/reviews`
- `DELETE /api/v1/traveler/reviews`
- `GET /api/v1/traveler/submission-status`
- `GET /api/v1/traveler/itineraries`
- `GET /api/v1/traveler/itineraries/form-meta`
- `POST /api/v1/traveler/itineraries`
- `GET /api/v1/traveler/itineraries/{itinerary}`
- `PUT /api/v1/traveler/itineraries/{itinerary}`
- `DELETE /api/v1/traveler/itineraries/{itinerary}`

### Travel Agency

- `GET /api/v1/agency/dashboard`
- `GET /api/v1/agency/profile`
- `PATCH /api/v1/agency/profile`
- `GET /api/v1/agency/verification`
- `POST /api/v1/agency/verification`
- `GET /api/v1/agency/packages`
- `POST /api/v1/agency/packages`
- `GET /api/v1/agency/packages/{package}`
- `PUT /api/v1/agency/packages/{package}`

### Admin

- `GET /api/v1/admin/dashboard`
- `GET /api/v1/admin/moderate-content`
- `GET /api/v1/admin/moderation/destinations`
- `GET /api/v1/admin/moderation/destinations/{destination}`
- `PATCH /api/v1/admin/moderation/destinations/{destination}`
- `GET /api/v1/admin/moderation/itineraries`
- `GET /api/v1/admin/moderation/itineraries/{itinerary}`
- `PATCH /api/v1/admin/moderation/itineraries/{itinerary}`
- `GET /api/v1/admin/moderation/packages`
- `GET /api/v1/admin/moderation/packages/{package}`
- `PATCH /api/v1/admin/moderation/packages/{package}`
- `GET /api/v1/admin/agency-verification`
- `GET /api/v1/admin/agency-verification/{agencyProfile}`
- `PATCH /api/v1/admin/agency-verification/{agencyProfile}`
- `GET /api/v1/admin/user-management`
- `PATCH /api/v1/admin/user-management/{user}`
- `GET /api/v1/admin/reports-logs`

## Mobile Client Notes

- Send `Accept: application/json` on every request.
- Send `Content-Type: application/json` for JSON payloads.
- Replace the stored token with the new `token` returned by `POST /api/v1/auth/refresh`.
- Clear the local session if the API returns `401` and refresh also fails.

## OpenAPI Reference

- Swagger UI: `/docs/api`
- OpenAPI JSON: `/docs/api.json`

For field-level request and response details, use the generated OpenAPI spec from the extracted `api/` app.
