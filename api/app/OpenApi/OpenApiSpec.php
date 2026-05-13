<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: 'v1',
    title: 'TourlyYours API Docs',
    description: 'TourlyYours extracted API documentation. Web and mobile clients authenticate with JWT Bearer tokens.'
)]
#[OA\Server(
    url: 'http://localhost:8000/api',
    description: 'TourlyYours API server'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT'
)]
#[OA\Schema(
    schema: 'User',
    required: ['id', 'name', 'first_name', 'last_name', 'email', 'role', 'account_status', 'profile_completed'],
    properties: [
        new OA\Property(property: 'id', type: 'integer'),
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'first_name', type: 'string'),
        new OA\Property(property: 'last_name', type: 'string'),
        new OA\Property(property: 'email', type: 'string', format: 'email'),
        new OA\Property(property: 'role', type: 'string', enum: ['traveler', 'travel_agency', 'admin']),
        new OA\Property(property: 'account_status', type: 'string'),
        new OA\Property(property: 'profile_completed', type: 'boolean'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'AuthTokenResponse',
    required: ['message', 'token', 'token_type', 'expires_in', 'user'],
    properties: [
        new OA\Property(property: 'message', type: 'string'),
        new OA\Property(property: 'token', type: 'string'),
        new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
        new OA\Property(property: 'expires_in', type: 'integer', example: 3600),
        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'AuthUserResponse',
    required: ['user'],
    properties: [
        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'MessageResponse',
    required: ['message'],
    properties: [
        new OA\Property(property: 'message', type: 'string'),
    ],
    type: 'object'
)]
class OpenApiSpec
{
}
