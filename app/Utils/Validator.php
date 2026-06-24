<?php

declare(strict_types=1);

namespace App\Utils;

/**
 * Validator
 *
 * Lightweight request validation helper.
 *
 * Usage:
 *   $v = new Validator(['name' => 'Alice', 'age' => 17]);
 *   $v->required(['name', 'email'])
 *     ->string('name', 2, 100)
 *     ->email('email')
 *     ->min('age', 18);
 *
 *   if ($v->fails()) {
 *       Flight::json(['errors' => $v->errors()], 422);
 *       exit;
 *   }
 */
class Validator
{
    /** @var array<string, mixed> */
    private array $data;

    /** @var array<string, string[]> */
    private array $errors = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    // ── Rule methods (chainable) ──────────────────────────────────────────────

    public function required(array $fields): static
    {
        foreach ($fields as $field) {
            if (!isset($this->data[$field]) || $this->data[$field] === '') {
                $this->addError($field, "The {$field} field is required.");
            }
        }
        return $this;
    }

    public function string(string $field, int $min = 0, int $max = PHP_INT_MAX): static
    {
        if (!isset($this->data[$field])) {
            return $this;
        }
        $value = $this->data[$field];
        if (!is_string($value)) {
            $this->addError($field, "The {$field} field must be a string.");
            return $this;
        }
        $len = mb_strlen($value);
        if ($len < $min) {
            $this->addError($field, "The {$field} field must be at least {$min} characters.");
        }
        if ($len > $max) {
            $this->addError($field, "The {$field} field must not exceed {$max} characters.");
        }
        return $this;
    }

    public function email(string $field): static
    {
        if (!isset($this->data[$field])) {
            return $this;
        }
        if (!filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, "The {$field} field must be a valid email address.");
        }
        return $this;
    }

    public function min(string $field, int|float $min): static
    {
        if (!isset($this->data[$field])) {
            return $this;
        }
        if ($this->data[$field] < $min) {
            $this->addError($field, "The {$field} field must be at least {$min}.");
        }
        return $this;
    }

    public function max(string $field, int|float $max): static
    {
        if (!isset($this->data[$field])) {
            return $this;
        }
        if ($this->data[$field] > $max) {
            $this->addError($field, "The {$field} field must not be greater than {$max}.");
        }
        return $this;
    }

    public function integer(string $field): static
    {
        if (!isset($this->data[$field])) {
            return $this;
        }
        if (!is_int($this->data[$field]) && !ctype_digit((string) $this->data[$field])) {
            $this->addError($field, "The {$field} field must be an integer.");
        }
        return $this;
    }

    public function float(string $field): static
    {
        if (!isset($this->data[$field])) {
            return $this;
        }
        if (!is_float($this->data[$field]) && !ctype_digit((string) $this->data[$field])) {
            $this->addError($field, "The {$field} field must be a float.");
        }
        return $this;
    }

    public function in(string $field, array $allowed): static
    {
        if (!isset($this->data[$field])) {
            return $this;
        }
        if (!in_array($this->data[$field], $allowed, true)) {
            $this->addError($field, "The {$field} field must be one of: " . implode(', ', $allowed) . '.');
        }
        return $this;
    }

    public function confirmed(string $field, string $confirmationField): static
    {
        if (($this->data[$field] ?? null) !== ($this->data[$confirmationField] ?? null)) {
            $this->addError($field, "The {$field} confirmation does not match.");
        }
        return $this;
    }

    // ── Result helpers ────────────────────────────────────────────────────────

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    /** @return array<string, string[]> */
    public function errors(): array
    {
        return $this->errors;
    }

    // ── Utility ───────────────────────────────────────────────────────────────

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    /**
     * Factory helper: Validator::make($data)->required([...])->...
     */
    public static function make(array $data): static
    {
        return new static($data);
    }
}
