<?php

declare(strict_types=1);

namespace App\Middleware;

/**
 * CorsMiddleware
 *
 * Adds Cross-Origin Resource Sharing headers to every response.
 * Handles pre-flight OPTIONS requests and terminates them early.
 */
class CorsMiddleware
{
    public function handle(): void
    {
        $config = \Flight::get('config');
        $origin = $config['app']['url'] ?? '*';

        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Authorization, Content-Type, Accept, X-Requested-With');
        header('Access-Control-Max-Age: 86400');
        header('Access-Control-Allow-Credentials: true');

        // Respond to pre-flight immediately
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(204);
            exit;
        }
    }

    /**
     * Called by Flight when used as route-group middleware.
     */
    public function before(): void
    {
        $this->handle();
    }
}
