<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Exceptions\HttpException;

/**
 * RateLimitMiddleware
 *
 * Implements a simple in-process sliding-window rate limiter backed by APCu.
 * Falls back gracefully when APCu is not available (rate-limiting is skipped).
 *
 * Configuration (via .env):
 *   RATE_LIMIT_MAX_REQUESTS  – max requests per window (default: 60)
 *   RATE_LIMIT_WINDOW_SECONDS – window size in seconds   (default: 60)
 */
class RateLimitMiddleware
{
    private int $maxRequests;
    private int $windowSeconds;

    public function __construct()
    {
        $config = \Flight::get('config');
        $this->maxRequests   = $config['rate_limit']['max_requests']   ?? 60;
        $this->windowSeconds = $config['rate_limit']['window_seconds'] ?? 60;
    }

    public function before(): void
    {
        if (!extension_loaded('apcu') || !apcu_enabled()) {
            // APCu not available – skip rate limiting silently
            return;
        }

        $ip  = $this->getClientIp();
        $key = 'rate_limit:' . md5($ip);
        $now = time();

        $data = apcu_fetch($key) ?: ['count' => 0, 'reset_at' => $now + $this->windowSeconds];

        // Reset window if expired
        if ($now >= $data['reset_at']) {
            $data = ['count' => 0, 'reset_at' => $now + $this->windowSeconds];
        }

        $data['count']++;
        apcu_store($key, $data, $this->windowSeconds);

        $remaining = max(0, $this->maxRequests - $data['count']);
        $resetAt   = $data['reset_at'];

        header('X-RateLimit-Limit: ' . $this->maxRequests);
        header('X-RateLimit-Remaining: ' . $remaining);
        header('X-RateLimit-Reset: ' . $resetAt);

        if ($data['count'] > $this->maxRequests) {
            header('Retry-After: ' . ($resetAt - $now));
            \Flight::json([
                'success' => false,
                'error'   => [
                    'code'       => 429,
                    'message'    => 'Too many requests. Please slow down.',
                    'retry_after' => $resetAt - $now,
                ],
            ], 429);
            exit;
        }
    }

    private function getClientIp(): string
    {
        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $header) {
            if (!empty($_SERVER[$header])) {
                return trim(explode(',', $_SERVER[$header])[0]);
            }
        }

        return '0.0.0.0';
    }
}
