<?php

namespace App\Infrastructure\Repository;

use App\Domain\User\User;
use App\Domain\User\IUserRepository;
use App\Domain\User\UserId;

class InMemoryUserRepository implements IUserRepository
{
    // In-memory storage (for testing/development)
    /** @var array<string, User> */
    private array $users = [];

    public function save(User $user): void
    {
        $this->users[$user->getId()->getValue()] = $user;
    }

    public function findById(UserId $id): ?User
    {
        return $this->users[$id->getValue()] ?? null;
    }

    public function findByEmail(string $email): ?User
    {
        foreach ($this->users as $user) {
            if ($user->getEmail() === $email) {
                return $user;
            }
        }
        return null;
    }

    public function findAll(): array
    {
        return array_values($this->users);
    }

    public function delete(UserId $id): void
    {
        unset($this->users[$id->getValue()]);
    }

    public function findUsersWithOverdueFees(): array
    {
        return array_filter(
            $this->users,
            fn(User $user) => $user->getOverdueFees() > 0
        );
    }
}