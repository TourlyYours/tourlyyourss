# Web Frontend

Vite + React + TypeScript frontend for the separated TourlyYours web client.

## Requirements

- Node.js 18+
- npm

## Setup

```bash
npm install
cp .env.example .env
```

## Run

```bash
npm run dev
```

Frontend runs at `http://localhost:5173`.

## Build

```bash
npm run build
```

## Environment

- `VITE_API_BASE_URL` points to the extracted Laravel API.

## Implemented Routes

- `/login`
- `/register`
- `/profile`
- `/traveler/dashboard`
- `/traveler/destinations`
- `/traveler/community-itineraries`
- `/traveler/agencies`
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
