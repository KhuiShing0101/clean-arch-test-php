<?php

namespace App\Domain\User;

class UserId
{
    private string $value;

    private function __construct(string $value)
    {
        // Validate: must be exactly 8 digits
        if (!preg_match('/^\d{8}$/', $value)) {
            throw new \InvalidArgumentException(
                'UserId must be exactly 8 digits. Got: ' . $value
            );
        }

        $this->value = $value;
    }

    // Factory method for creating with validation
    public static function fromString(string $value): self
    {
        return new self($value);
    }

    // Factory method for generating random 8-digit ID
    public static function generate(): self
    {
        $randomId = str_pad((string) rand(10000000, 99999999), 8, '0', STR_PAD_LEFT);
        return new self($randomId);
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function equals(UserId $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}