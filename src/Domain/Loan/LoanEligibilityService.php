<?php

namespace App\Domain\Loan;

use App\Domain\User\User;
use App\Domain\Book\Book;

class LoanEligibilityService
{
    public function canBorrow(User $user, Book $book): bool
    {
        // Rule 1: User must not have reached max loan limit
        if (!$user->canBorrowMore()) {
            return false;
        }

        // Rule 2: User must not have overdue books
        if ($user->hasOverdueBooks()) {
            return false;
        }

        // Rule 3: Book must have available copies
        if (!$book->canBorrow()) {
            return false;
        }

        return true;
    }

    public function getIneligibilityReason(User $user, Book $book): ?string
    {
        if (!$user->canBorrowMore()) {
            return sprintf(
                'User has reached maximum loan limit (%d books)',
                $user->getMaxLoans()
            );
        }

        if ($user->hasOverdueBooks()) {
            return 'User has overdue books';
        }

        if (!$book->canBorrow()) {
            return sprintf(
                'No copies available for book "%s"',
                $book->getTitle()
            );
        }

        return null;
    }
}