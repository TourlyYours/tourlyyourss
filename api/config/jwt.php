<?php

return [
    'secret' => env('JWT_SECRET', env('APP_KEY')),
    'issuer' => env('JWT_ISSUER', env('APP_URL', 'http://localhost:8000')),
    'ttl' => (int) env('JWT_TTL', 60),
    'algo' => env('JWT_ALGO', 'HS256'),
];
