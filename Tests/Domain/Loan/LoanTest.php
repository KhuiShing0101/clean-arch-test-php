<?php

namespace Tests\Domain\Loan;

use PHPUnit\Framework\TestCase;
use App\Domain\Loan\Loan;
use App\Domain\Loan\LoanId;
use App\Domain\User\UserId;
use App\Domain\Book\BookId;

class LoanTest extends TestCase
{
    public function testDueDateIsCalculatedCorrectly(): void
    {
        $borrowedAt = new \DateTimeImmutable('2025-01-01');

        $loan = new Loan(
            new LoanId('loan-123'),
            UserId::fromString('12345678'),
            new BookId('book-789'),
            $borrowedAt
        );

        $expectedDueDate = new \DateTimeImmutable('2025-01-15');
        $this->assertEquals($expectedDueDate, $loan->getDueDate());
    }

    public function testLoanIsOverdueAfterDueDate(): void
    {
        $borrowedAt = new \DateTimeImmutable('2025-01-01');
        $currentDate = new \DateTimeImmutable('2025-01-20');

        $loan = new Loan(
            new LoanId('loan-123'),
            UserId::fromString('12345678'),
            new BookId('book-789'),
            $borrowedAt
        );

        $this->assertTrue($loan->isOverdue($currentDate));
    }

    public function testCanMarkLoanAsReturned(): void
    {
        $loan = new Loan(
            new LoanId('loan-123'),
            UserId::fromString('12345678'),
            new BookId('book-789')
        );

        $this->assertFalse($loan->isReturned());

        $loan->markAsReturned();

        $this->assertTrue($loan->isReturned());
        $this->assertNotNull($loan->getReturnedAt());
    }
}