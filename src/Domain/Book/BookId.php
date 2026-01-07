<?php

namespace App\Domain\Book;

class BookId
{
    // WHY private? Immutability - no external code can change this
    // WHY typed? PHP 7.4+ enforces type safety at runtime
    private string $value;

    // WHY validate in constructor? "Fail fast" - catch errors early
    // After this runs successfully, object is GUARANTEED valid
    public function __construct(string $value)
    {
        // WHY check empty? Business rule: IDs must exist
        // Better to fail here than get empty ID in database
        if (empty($value)) {
            throw new \InvalidArgumentException('BookId cannot be empty');
        }

        // WHY no setter? Value Objects are immutable
        // Once created, they never change (like a serial number)
        $this->value = $value;
    }

    // WHY getter? Need to access value without exposing internals
    // Returns primitive for database/API use
    public function getValue(): string
    {
        return $this->value;
    }

    // WHY equals method? Value Objects compare by VALUE not identity
    // Two BookId("123") are "equal" even if different objects
    public function equals(BookId $other): bool
    {
        return $this->value === $other->value;
    }

    // WHY __toString? Convenience for logging/debugging
    // echo $bookId works naturally
    public function __toString(): string
    {
        return $this->value;
    }
}