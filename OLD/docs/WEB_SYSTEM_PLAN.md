# TourlyYours Web System Plan

This file translates the thesis scope into the Laravel web build now present in this repository.

For future architecture work that separates this Laravel monolith into dedicated `api/` and `web/` applications, use [MONOLITH_SEPARATION_PLAYBOOK.md](/c:/VSCODE/tourlyyours/laravel/docs/MONOLITH_SEPARATION_PLAYBOOK.md) as the migration guide. This document remains the source of truth for current web scope and actor responsibilities.

## Actor Scope

- `traveler`: web access for registration, login, profile management, profiling questionnaire, destination browsing, destination reviews, AI itinerary generation, saved itineraries, and agency recommendations.
- `travel_agency`: web access for agency registration, profile management, verified contact links, package management, and recommendation visibility.
- `admin`: web dashboard for moderation, agency verification, user oversight, and reporting.

## Web-Only Adjustment

The thesis distinguishes web and mobile responsibilities. In the thesis, traveler destination and community itinerary submission belong to mobile. For this web-only implementation:

- traveler web keeps browsing, itinerary generation, reviews, recommendations, and status monitoring
- agency and admin remain full web actors
- destination and community-itinerary moderation data structures stay in the schema so future expansion does not require a redesign

## Core Laravel Domain

- `users`: single auth table with role separation
- `traveler_profiles`: questionnaire/profile classification data
- `agency_profiles`: agency registration and verification data
- `destinations`: approved or moderated destination catalog limited to CALABARZON in the thesis scope
- `destination_reviews`: traveler reviews with moderation fields
- `itineraries`, `itinerary_days`, `itinerary_stops`: AI-generated and curated itinerary storage
- `agency_packages`: agency packages used later for CBF matching
- `referrals`: non-transactional redirect logging for agency contact clicks

## Build Order

1. Role-based auth and dashboards
2. Traveler profiling questionnaire and profile classification
3. Destination browsing and review workflows
4. AI itinerary generation with OpenAI prompt assembly from approved destinations and curated itineraries
5. Agency package management and CBF recommendation scoring
6. Admin moderation queues, reports, and verification tools

## Immediate Next Slice

- implement traveler questionnaire forms and persistence
- build itinerary generation service and prompt templates
- add CRUD flows for agency packages and admin moderation screens
