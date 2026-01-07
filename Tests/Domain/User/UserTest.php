<?php

namespace Tests\Domain;

use App\Domain\User\User;
use App\Domain\User\UserId;
use App\Domain\User\Email;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function testCanCreateValidUser(): void
    {
        $user = new User(
            new UserId('user-123'),
            'John Doe',
            new Email('john@example.com'),
            0,
            false
        );

        $this->assertEquals('user-123', $user->getId()->getValue());
        $this->assertEquals('John Doe', $user->getName());
        $this->assertEquals('john@example.com', $user->getEmail()->getValue());
    }

    public function testCannotBorrowMoreWhenMaxLoansReached(): void
    {
        $user = new User(
            new UserId('user-123'),
            'John Doe',
            new Email('john@example.com'),
            5,
            false
        );

        $this->assertFalse($user->canBorrowMore());
    }

    public function testCanBorrowMoreWhenUnderLimit(): void
    {
        $user = new User(
            new UserId('user-123'),
            'John Doe',
            new Email('john@example.com'),
            2,
            false
        );

        $this->assertTrue($user->canBorrowMore());
    }
}