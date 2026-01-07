<?php

namespace Tests\Domain\Loan;

use PHPUnit\Framework\TestCase;
use App\Domain\Loan\LoanEligibilityService;
use App\Domain\User\user;
use App\Domain\Book\Book;
use App\Domain\User\UserId;
use App\Domain\User\Email;
use App\Domain\Book\BookId;
use App\Domain\Book\ISBN;

class LoanEligibilityServiceTest extends TestCase
{
    private LoanEligibilityService $service;

    protected function setUp(): void
    {
        $this->service = new LoanEligibilityService();
    }

    public function testUserCanBorrowWhenAllConditionsMet(): void
    {
        $user = new User(
            UserId::fromString('12345678'),
            'John Doe',
            new Email('john@example.com'),
            0,
            false
        );

        $book = new Book(
            new BookId('book-456'),
            'Clean Architecture',
            new ISBN('9780134494166'),
            3
        );

        $this->assertTrue($this->service->canBorrow($user, $book));
    }

    public function testUserCannotBorrowWhenMaxLoansReached(): void
    {
        $user = new User(
            UserId::fromString('12345678'),
            'John Doe',
            new Email('john@example.com'),
            5,
            false
        );

        $book = new Book(
            new BookId('book-456'),
            'Clean Architecture',
            new ISBN('9780134494166'),
            3
        );

        $this->assertFalse($this->service->canBorrow($user, $book));
    }
}