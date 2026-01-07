<?php

namespace App\Domain\User;

// Repository interface defined in domain layer
interface IUserRepository
{
    public function save(User $user): void;
    public function findById(UserId $id): ?User;
    public function findByEmail(string $email): ?User;
    /** @return User[] */
    public function findAll(): array;
    public function delete(UserId $id): void;
    /** @return User[] */
    public function findUsersWithOverdueFees(): array;
}