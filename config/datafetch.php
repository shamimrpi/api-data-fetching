<?php

return [
    'api_base_url' => env('API_BASE_URL', 'https://jsonplaceholder.typicode.com'),
    'api_timeout' => env('API_TIMEOUT', 30),
    'api_retry_attempts' => env('API_RETRY_ATTEMPTS', 3),
    'api_chunk_size' => env('API_CHUNK_SIZE', 100),
    'default_per_page' => env('DEFAULT_PER_PAGE', 50),
    
    'resources' => [
        'users' => [
            'endpoint' => '/users',
            'model' => \App\Models\User::class,
            'fields' => ['id', 'name', 'username', 'email', 'phone', 'website', 'company', 'address'],
        ],
    ],
    
    'queue' => [
        'connection' => env('QUEUE_CONNECTION', 'database'),
        'queue' => env('QUEUE_QUEUE', 'default'),
        'retry_after' => env('QUEUE_RETRY_AFTER', 90),
    ],
];