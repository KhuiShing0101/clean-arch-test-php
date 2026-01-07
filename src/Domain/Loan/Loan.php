<?php

namespace App\Domain\Loan;

use App\Domain\Loan\LoanId;
use App\Domain\User\UserId;
use App\Domain\Book\BookId;

class Loan
{
    private LoanId $id;
    private UserId $userId;
    private BookId $bookId;
    private \DateTimeImmutable $borrowedAt;
    private \DateTimeImmutable $dueDate;
    private ?\DateTimeImmutable $returnedAt;

    private const LOAN_PERIOD_DAYS = 14;

    public function __construct(
        LoanId $id,
        UserId $userId,
        BookId $bookId,
        \DateTimeImmutable $borrowedAt = null,
        ?\DateTimeImmutable $returnedAt = null
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->bookId = $bookId;
        $this->borrowedAt = $borrowedAt ?? new \DateTimeImmutable();
        $this->dueDate = $this->calculateDueDate($this->borrowedAt);
        $this->returnedAt = $returnedAt;
    }

    private function calculateDueDate(\DateTimeImmutable $borrowedAt): \DateTimeImmutable
    {
        return $borrowedAt->modify('+' . self::LOAN_PERIOD_DAYS . ' days');
    }

    public function isOverdue(\DateTimeImmutable $currentDate = null): bool
    {
        $currentDate = $currentDate ?? new \DateTimeImmutable();
        return $currentDate > $this->dueDate && $this->returnedAt === null;
    }

    public function isReturned(): bool
    {
        return $this->returnedAt !== null;
    }

    public function markAsReturned(\DateTimeImmutable $returnedAt = null): void
    {
        if ($this->isReturned()) {
            throw new \DomainException('Loan has already been returned');
        }

        $this->returnedAt = $returnedAt ?? new \DateTimeImmutable();
    }

    public function getDaysUntilDue(\DateTimeImmutable $currentDate = null): int
    {
        $currentDate = $currentDate ?? new \DateTimeImmutable();
        $interval = $currentDate->diff($this->dueDate);

        return $interval->invert ? -$interval->days : $interval->days;
    }

    // Getters
    public function getId(): LoanId { return $this->id; }
    public function getUserId(): UserId { return $this->userId; }
    public function getBookId(): BookId { return $this->bookId; }
    public function getBorrowedAt(): \DateTimeImmutable { return $this->borrowedAt; }
    public function getDueDate(): \DateTimeImmutable { return $this->dueDate; }
    public function getReturnedAt(): ?\DateTimeImmutable { return $this->returnedAt; }
    public function getLoanPeriodDays(): int { return self::LOAN_PERIOD_DAYS; }
}