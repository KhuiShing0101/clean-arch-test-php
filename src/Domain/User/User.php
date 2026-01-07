<?php

namespace App\Domain\User;

use App\Domain\User\UserId;
use App\Domain\User\Email;

class User
{
    private UserId $id;
    private string $name;
    private Email $email;
    private int $currentLoanCount;
    private bool $hasOverdueBooks;

    private const MAX_LOANS = 5;

    public function __construct(
        UserId $id,
        string $name,
        Email $email,
        int $currentLoanCount = 0,
        bool $hasOverdueBooks = false
    ) {
        if (empty($name)) {
            throw new \InvalidArgumentException('Name cannot be empty');
        }

        if ($currentLoanCount < 0) {
            throw new \InvalidArgumentException('Loan count cannot be negative');
        }

        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->currentLoanCount = $currentLoanCount;
        $this->hasOverdueBooks = $hasOverdueBooks;
    }

    public function canBorrowMore(): bool
    {
        return $this->currentLoanCount < self::MAX_LOANS;
    }

    public function incrementLoanCount(): void
    {
        $this->currentLoanCount++;
    }

    public function decrementLoanCount(): void
    {
        if ($this->currentLoanCount > 0) {
            $this->currentLoanCount--;
        }
    }

    public function markAsHavingOverdueBooks(): void
    {
        $this->hasOverdueBooks = true;
    }

    public function clearOverdueBooks(): void
    {
        $this->hasOverdueBooks = false;
    }

    // Getters
    public function getId(): UserId { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): Email { return $this->email; }
    public function getCurrentLoanCount(): int { return $this->currentLoanCount; }
    public function hasOverdueBooks(): bool { return $this->hasOverdueBooks; }
    public function getMaxLoans(): int { return self::MAX_LOANS; }
}