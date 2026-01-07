<?php

namespace App\Domain\Book;

class ISBN
{
    private string $value;

    public function __construct(string $value)
    {
        $cleanValue = preg_replace('/[\s-]/', '', $value);

        if (!preg_match('/^\d{13}$/', $cleanValue)) {
            throw new \InvalidArgumentException(
                'ISBN must be 13 digits. Got: ' . $value
            );
        }

        $this->value = $cleanValue;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function getFormatted(): string
    {
        return substr($this->value, 0, 3) . '-' .
               substr($this->value, 3, 1) . '-' .
               substr($this->value, 4, 2) . '-' .
               substr($this->value, 6, 6) . '-' .
               substr($this->value, 12, 1);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}