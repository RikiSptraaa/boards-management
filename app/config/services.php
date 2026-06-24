<?php

declare(strict_types=1);

use App\Middleware\CorsMiddleware;
use App\Services\DatabaseService;
use App\Services\JwtService;

$config = require __DIR__ . '/config.php';

// ── Flight engine configuration ───────────────────────────────────────────────
Flight::set('flight.log_errors', $config['app']['debug']);
Flight::set('config', $config);

// ── Database ──────────────────────────────────────────────────────────────────
Flight::register('db', DatabaseService::class, [$config['database']]);

// ── JWT ───────────────────────────────────────────────────────────────────────
Flight::register('jwt', JwtService::class, [$config['jwt']]);

// ── Board Service ─────────────────────────────────────────────────────────────
Flight::register('boardService', \App\Services\BoardService::class, [
    new \App\Repositories\BoardRepository(Flight::db())
]);

// ── Global error handler ──────────────────────────────────────────────────────
Flight::map('error', function (Throwable $e) use ($config) {
    $statusCode = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;

    if ($config['app']['debug']) {
        $message = $e->getMessage();
        $trace   = $e->getTraceAsString();
    } else {
        $message = 'An internal server error occurred.';
        $trace   = null;
    }

    Flight::json([
        'success' => false,
        'error'   => [
            'code'    => $statusCode,
            'message' => $message,
            'trace'   => $trace,
        ],
    ], $statusCode);
});

// ── 404 handler ───────────────────────────────────────────────────────────────
Flight::map('notFound', function () {
    Flight::json([
        'success' => false,
        'error'   => [
            'code'    => 404,
            'message' => 'The requested endpoint was not found.',
        ],
    ], 404);
});
