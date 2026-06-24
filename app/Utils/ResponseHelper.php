<?php

declare(strict_types=1);

namespace App\Utils;

/**
 * ResponseHelper
 *
 * Standardised JSON response factory.
 * All API responses use a consistent envelope:
 *
 *   { "success": bool, "data": ..., "meta": ..., "error": ... }
 */
class ResponseHelper
{
    /**
     * 200 OK with a data payload.
     *
     * @param  mixed  $data
     * @param  array<string, mixed> $meta  Optional pagination / extra metadata
     */
    public static function ok(mixed $data, array $meta = []): void
    {
        $body = ['success' => true, 'data' => $data];
        if (!empty($meta)) {
            $body['meta'] = $meta;
        }
        \Flight::json($body, 200);
    }

    /**
     * 201 Created.
     *
     * @param  mixed $data
     */
    public static function created(mixed $data): void
    {
        \Flight::json(['success' => true, 'data' => $data], 201);
    }

    /**
     * 204 No Content.
     */
    public static function noContent(): void
    {
        \Flight::response()->status(204)->send();
    }

    /**
     * 400 Bad Request.
     */
    public static function badRequest(string $message, array $errors = []): void
    {
        $body = [
            'success' => false,
            'error'   => ['code' => 400, 'message' => $message],
        ];
        if (!empty($errors)) {
            $body['error']['errors'] = $errors;
        }
        \Flight::json($body, 400);
    }

    /**
     * 401 Unauthorized.
     */
    public static function unauthorized(string $message = 'Unauthorized.'): void
    {
        \Flight::json([
            'success' => false,
            'error'   => ['code' => 401, 'message' => $message],
        ], 401);
    }

    /**
     * 403 Forbidden.
     */
    public static function forbidden(string $message = 'Forbidden.'): void
    {
        \Flight::json([
            'success' => false,
            'error'   => ['code' => 403, 'message' => $message],
        ], 403);
    }

    /**
     * 404 Not Found.
     */
    public static function notFound(string $message = 'Resource not found.'): void
    {
        \Flight::json([
            'success' => false,
            'error'   => ['code' => 404, 'message' => $message],
        ], 404);
    }

    /**
     * 422 Unprocessable Entity – validation errors.
     *
     * @param array<string, string[]> $errors
     */
    public static function validationError(array $errors): void
    {
        \Flight::json([
            'success' => false,
            'error'   => [
                'code'    => 422,
                'message' => 'Validation failed.',
                'errors'  => $errors,
            ],
        ], 422);
    }

    /**
     * 500 Internal Server Error.
     */
    public static function serverError(string $message = 'Internal server error.'): void
    {
        \Flight::json([
            'success' => false,
            'error'   => ['code' => 500, 'message' => $message],
        ], 500);
    }
}
