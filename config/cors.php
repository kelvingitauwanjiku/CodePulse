<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => [
        'http://localhost:3000', // Vue dev server (if you ever run Vue separately)
        'http://localhost:5173', // Vite dev server default
        'http://localhost:8000', // Laravel
        'http://127.0.0.1:8000', // your current browser origin
    ],
    'allowed_headers' => ['*'],
    'supports_credentials' => true,
];

