<?php

namespace tests\Domain\Book;

use PHPUnit\Framework\TestCase;
use App\Domain\Book\Book;
use App\Domain\Book\BookId;
use App\Domain\Book\ISBN;

class BookTest extends TestCase
{
    public function testCanCreateBook(): void
    {
        $book = new Book(
            new BookId('book-123'),
            'Clean Architecture',
            new ISBN('9780134494166'),
            3
        );

        $this->assertEquals('book-123', $book->getId()->getValue());
        $this->assertEquals('Clean Architecture', $book->getTitle());
        $this->assertEquals(3, $book->getAvailableCopies());
    }

    public function testCanBorrowWhenCopiesAvailable(): void
    {
        $book = new Book(
            new BookId('book-123'),
            'Clean Architecture',
            new ISBN('9780134494166'),
            2
        );

        $this->assertTrue($book->canBorrow());
    }

    public function testBorrowDecreasesAvailableCopies(): void
    {
        $book = new Book(
            new BookId('book-123'),
            'Clean Architecture',
            new ISBN('9780134494166'),
            2
        );

        $book->borrow();
        $this->assertEquals(1, $book->getAvailableCopies());
    }

    public function testCannotBorrowWhenNoCopies(): void
    {
        $book = new Book(
            new BookId('book-123'),
            'Clean Architecture',
            new ISBN('9780134494166'),
            0
        );

        $this->expectException(\DomainException::class);
        $book->borrow();
    }
}