<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\BoardController;
use App\Middleware\AuthMiddleware;
use App\Middleware\CorsMiddleware;
use App\Middleware\RateLimitMiddleware;

// ── CORS (runs before every request) ─────────────────────────────────────────
Flight::before('start', function () {
    (new CorsMiddleware())->handle();
});

Flight::group('/api/v1', function () {

    // Health-check
    Flight::route('GET /health', function () {
        Flight::json([
            'success' => true,
            'data'    => [
                'status'    => 'ok',
                'version'   => '1.0.0',
                'timestamp' => date('c'),
            ],
        ]);
    });

    // Boards
    Flight::route('GET /boards',        [BoardController::class, 'index']);
    Flight::route('POST /boards',       [BoardController::class, 'store']);
    Flight::route('GET /boards/@id',    [BoardController::class, 'show']);
    Flight::route('PUT /boards/@id',    [BoardController::class, 'update']);
    Flight::route('DELETE /boards/@id', [BoardController::class, 'destroy']);

}, [new RateLimitMiddleware()]);


