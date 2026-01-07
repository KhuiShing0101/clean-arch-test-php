<?php

namespace tests\Domain\Book;

use PHPUnit\Framework\TestCase;
use App\Domain\Book\ISBN;

class ISBNTest extends TestCase
{
    public function testCanCreateValidISBN(): void
    {
        $isbn = new ISBN('9780134494166');
        $this->assertEquals('9780134494166', $isbn->getValue());
    }

    public function testCanCreateISBNWithHyphens(): void
    {
        $isbn = new ISBN('978-0-13-449416-6');
        $this->assertEquals('9780134494166', $isbn->getValue());
    }

    public function testInvalidISBNThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new ISBN('invalid');
    }

    public function testFormatsISBNCorrectly(): void
    {
        $isbn = new ISBN('9780134494166');
        $this->assertEquals('978-0-13-449416-6', $isbn->getFormatted());
    }
}