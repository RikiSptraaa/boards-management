<?php

declare(strict_types=1);

namespace App\Services;

/**
 * ResponseBuilderService
 *
 * A fluent, chainable builder for constructing standardised JSON API responses.
 * Produces the same envelope used across the application:
 *
 *   { "success": bool, "data": ..., "meta": ..., "error": ... }
 *
 * Usage:
 *   ResponseBuilderService::make()
 *       ->success()
 *       ->data($boards)
 *       ->meta(['pagination' => [...]])
 *       ->status(200)
 *       ->send();
 *
 *   ResponseBuilderService::make()
 *       ->fail()
 *       ->error(404, 'Board not found.')
 *       ->send();
 */
class ResponseBuilderService
{
    // ── Internal state ────────────────────────────────────────────────────────

    private bool   $success    = true;
    private int    $statusCode = 200;
    private mixed  $data       = null;
    private array  $meta       = [];
    private ?array $error      = null;
    private array  $headers    = [];

    // ── Constructor / factory ─────────────────────────────────────────────────

    private function __construct() {}

    /**
     * Create a new builder instance.
     */
    public static function make(): static
    {
        return new static();
    }

    // ── Success / failure shortcuts ───────────────────────────────────────────

    /**
     * Mark the response as successful (default).
     */
    public function success(): static
    {
        $this->success = true;
        return $this;
    }

    /**
     * Mark the response as failed.
     */
    public function fail(): static
    {
        $this->success = false;
        return $this;
    }

    // ── Payload builders ──────────────────────────────────────────────────────

    /**
     * Set the `data` payload.
     */
    public function data(mixed $data): static
    {
        $this->data = $data;
        return $this;
    }

    /**
     * Set (or merge into) the `meta` object.
     */
    public function meta(array $meta): static
    {
        $this->meta = array_merge($this->meta, $meta);
        return $this;
    }

    /**
     * Add pagination info to `meta` in one call.
     *
     * @param int $page        Current page (1-based).
     * @param int $perPage     Items per page.
     * @param int $total       Total number of items.
     */
    public function paginate(int $page, int $perPage, int $total): static
    {
        return $this->meta([
            'pagination' => [
                'page'        => $page,
                'per_page'    => $perPage,
                'total'       => $total,
                'total_pages' => $perPage > 0 ? (int) ceil($total / $perPage) : 1,
            ],
        ]);
    }

    /**
     * Set the error payload.
     *
     * @param int    $code     HTTP / application error code.
     * @param string $message  Human-readable message.
     * @param array  $errors   Optional field-level validation errors.
     */
    public function error(int $code, string $message, array $errors = []): static
    {
        $this->error = ['code' => $code, 'message' => $message];

        if (!empty($errors)) {
            $this->error['errors'] = $errors;
        }

        // Mirror the code as the HTTP status when not already overridden.
        if ($this->statusCode === 200) {
            $this->statusCode = $code;
        }

        return $this->fail();
    }

    // ── HTTP status ───────────────────────────────────────────────────────────

    /**
     * Override the HTTP status code explicitly.
     */
    public function status(int $code): static
    {
        $this->statusCode = $code;
        return $this;
    }

    /**
     * Append a custom response header.
     */
    public function header(string $name, string $value): static
    {
        $this->headers[$name] = $value;
        return $this;
    }

    // ── Named status presets ──────────────────────────────────────────────────

    /** Preset: 200 OK */
    public function ok(): static
    {
        return $this->success()->status(200);
    }

    /** Preset: 201 Created */
    public function created(): static
    {
        return $this->success()->status(201);
    }

    /** Preset: 204 No Content */
    public function noContent(): static
    {
        return $this->success()->status(204);
    }

    /** Preset: 400 Bad Request */
    public function badRequest(string $message, array $errors = []): static
    {
        return $this->status(400)->error(400, $message, $errors);
    }

    /** Preset: 401 Unauthorized */
    public function unauthorized(string $message = 'Unauthorized.'): static
    {
        return $this->status(401)->error(401, $message);
    }

    /** Preset: 403 Forbidden */
    public function forbidden(string $message = 'Forbidden.'): static
    {
        return $this->status(403)->error(403, $message);
    }

    /** Preset: 404 Not Found */
    public function notFound(string $message = 'Resource not found.'): static
    {
        return $this->status(404)->error(404, $message);
    }

    /** Preset: 422 Unprocessable Entity */
    public function validationError(array $errors, string $message = 'Validation failed.'): static
    {
        return $this->status(422)->error(422, $message, $errors);
    }

    /** Preset: 500 Internal Server Error */
    public function serverError(string $message = 'Internal server error.'): static
    {
        return $this->status(500)->error(500, $message);
    }

    // ── Build & send ──────────────────────────────────────────────────────────

    /**
     * Build the response envelope array without sending it.
     * Useful for testing or transforming before dispatch.
     *
     * @return array<string, mixed>
     */
    public function build(): array
    {
        $body = ['success' => $this->success];

        if ($this->data !== null) {
            $body['data'] = $this->data;
        }

        if (!empty($this->meta)) {
            $body['meta'] = $this->meta;
        }

        if ($this->error !== null) {
            $body['error'] = $this->error;
        }

        return $body;
    }

    /**
     * Emit the response via Flight and halt further execution.
     */
    public function send(): void
    {
        foreach ($this->headers as $name => $value) {
            header("{$name}: {$value}");
        }

        // 204 No Content must not include a body.
        if ($this->statusCode === 204) {
            \Flight::response()->status(204)->send();
            return;
        }

        \Flight::response()->status($this->statusCode);
        \Flight::json($this->build(), $this->statusCode);
    }
}
