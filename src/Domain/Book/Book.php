<?php

namespace App\Domain\Book;

use App\Domain\Book\BookId;
use App\Domain\Book\ISBN;

class Book
{
    private BookId $id;
    private string $title;
    private ISBN $isbn;
    private int $availableCopies;

    public function __construct(
        BookId $id,
        string $title,
        ISBN $isbn,
        int $availableCopies
    ) {
        if (empty($title)) {
            throw new \InvalidArgumentException('Title cannot be empty');
        }

        if ($availableCopies < 0) {
            throw new \InvalidArgumentException('Available copies cannot be negative');
        }

        $this->id = $id;
        $this->title = $title;
        $this->isbn = $isbn;
        $this->availableCopies = $availableCopies;
    }

    public function canBorrow(): bool
    {
        return $this->availableCopies > 0;
    }

    public function borrow(): void
    {
        if (!$this->canBorrow()) {
            throw new \DomainException('No copies available to borrow');
        }
        $this->availableCopies--;
    }

    public function returnBook(): void
    {
        $this->availableCopies++;
    }

    // Getters
    public function getId(): BookId { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getIsbn(): ISBN { return $this->isbn; }
    public function getAvailableCopies(): int { return $this->availableCopies; }
}