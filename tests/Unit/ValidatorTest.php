<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Utils\Validator;
use PHPUnit\Framework\TestCase;

class ValidatorTest extends TestCase
{
    public function test_passes_when_all_required_fields_present(): void
    {
        $v = Validator::make(['name' => 'Alice', 'email' => 'alice@example.com'])
            ->required(['name', 'email']);

        $this->assertTrue($v->passes());
        $this->assertFalse($v->fails());
        $this->assertEmpty($v->errors());
    }

    public function test_fails_when_required_field_missing(): void
    {
        $v = Validator::make(['name' => 'Alice'])
            ->required(['name', 'email']);

        $this->assertTrue($v->fails());
        $this->assertArrayHasKey('email', $v->errors());
    }

    public function test_email_rule_rejects_invalid_email(): void
    {
        $v = Validator::make(['email' => 'not-an-email'])
            ->email('email');

        $this->assertTrue($v->fails());
        $this->assertArrayHasKey('email', $v->errors());
    }

    public function test_email_rule_accepts_valid_email(): void
    {
        $v = Validator::make(['email' => 'hello@world.com'])
            ->email('email');

        $this->assertTrue($v->passes());
    }

    public function test_string_length_min_fails(): void
    {
        $v = Validator::make(['password' => 'abc'])
            ->string('password', 8);

        $this->assertTrue($v->fails());
        $this->assertArrayHasKey('password', $v->errors());
    }

    public function test_string_length_max_fails(): void
    {
        $v = Validator::make(['title' => str_repeat('a', 256)])
            ->string('title', 1, 255);

        $this->assertTrue($v->fails());
    }

    public function test_confirmed_fails_when_mismatch(): void
    {
        $v = Validator::make(['password' => 'abc123', 'password_confirmation' => 'xyz999'])
            ->confirmed('password', 'password_confirmation');

        $this->assertTrue($v->fails());
        $this->assertArrayHasKey('password', $v->errors());
    }

    public function test_in_rule_fails_on_invalid_value(): void
    {
        $v = Validator::make(['status' => 'archived'])
            ->in('status', ['active', 'inactive']);

        $this->assertTrue($v->fails());
    }

    public function test_multiple_rules_aggregate_errors(): void
    {
        $v = Validator::make([])
            ->required(['name', 'email', 'password'])
            ->email('email');

        $this->assertCount(3, $v->errors());
    }
}
