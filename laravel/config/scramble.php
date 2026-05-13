<?php

use Dedoc\Scramble\Http\Middleware\RestrictedDocsAccess;

return [
    'api_path' => 'api',

    'api_domain' => null,

    'export_path' => 'api.json',

    'info' => [
        'version' => env('API_VERSION', 'v1'),
        'description' => <<<'MARKDOWN'
TourlyYours API documentation for the current Laravel monolith.

This documentation covers the JSON API routes under `/api/*`.

Authentication:

- Public endpoints such as health check, login, and register do not require auth.
- Protected endpoints use Laravel Sanctum.
- Mobile and external API clients should send `Authorization: Bearer {token}`.
- Session-based auth remains available for first-party web flows.
MARKDOWN,
    ],

    'ui' => [
        'title' => 'TourlyYours API Docs',
        'theme' => 'light',
        'hide_try_it' => false,
        'hide_schemas' => false,
        'logo' => '',
        'try_it_credentials_policy' => 'include',
        'layout' => 'responsive',
    ],

    'servers' => null,

    'enum_cases_description_strategy' => 'description',

    'enum_cases_names_strategy' => false,

    'flatten_deep_query_parameters' => true,

    'middleware' => [
        'web',
        RestrictedDocsAccess::class,
    ],

    'extensions' => [],
];
