<?php

return [
    'paths' => ['api/*'],
    'allowed_methods' => ['GET', 'PUT', 'POST', 'DELETE', 'OPTIONS'],
    'allowed_origins' => array_map('trim', explode(',', env('FRONTEND_URL', 'http://localhost:5173,http://127.0.0.1:5173'))),
    'allowed_headers' => ['Accept', 'Content-Type', 'Authorization'],
    'exposed_headers' => ['Retry-After'],
    'max_age' => 600,
    'supports_credentials' => false,
];
