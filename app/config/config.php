<?php

declare(strict_types=1);

/**
 * Application configuration.
 * Loaded values come from the .env file via vlucas/phpdotenv.
 */
return [
    'app' => [
        'name'    => $_ENV['APP_NAME']  ?? 'Boards Management API',
        'env'     => $_ENV['APP_ENV']   ?? 'production',
        'debug'   => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
        'url'     => $_ENV['APP_URL']   ?? 'http://localhost:8000',
    ],

    'database' => [
        'driver'   => $_ENV['DB_DRIVER']   ?? 'mysql',
        'host'     => $_ENV['DB_HOST']     ?? '127.0.0.1',
        'port'     => (int) ($_ENV['DB_PORT'] ?? 3306),
        'database' => $_ENV['DB_DATABASE'] ?? 'boards_management',
        'username' => $_ENV['DB_USERNAME'] ?? 'root',
        'password' => $_ENV['DB_PASSWORD'] ?? '',
        'charset'  => $_ENV['DB_CHARSET']  ?? 'utf8mb4',
    ],
    'rate_limit' => [
        'max_requests'     => (int) ($_ENV['RATE_LIMIT_MAX_REQUESTS']     ?? 60),
        'window_seconds'   => (int) ($_ENV['RATE_LIMIT_WINDOW_SECONDS']   ?? 60),
    ],
];
