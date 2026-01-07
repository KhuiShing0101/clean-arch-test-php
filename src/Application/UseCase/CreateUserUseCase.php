<?php

namespace App\Application\UseCase;

use App\Domain\User\User;
use App\Domain\User\IUserRepository;

// Input DTO
class CreateUserInput
{
    public function __construct(
        public readonly string $name,
        public readonly string $email
    ) {}
}

// Output DTO
class CreateUserOutput
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $status,
        public readonly int $currentBorrowCount,
        public readonly float $overdueFees
    ) {}
}

class CreateUserUseCase
{
    // Constructor: Depends on repository interface
    public function __construct(
        private IUserRepository $userRepository
    ) {}

    public function execute(CreateUserInput $input): CreateUserOutput
    {
        // Business rule: Check duplicate email
        $existingUser = $this->userRepository->findByEmail($input->email);
        if ($existingUser !== null) {
            throw new \DomainException('User with this email already exists');
        }

        // Create user using factory method
        $user = User::create($input->name, $input->email);

        // Persist to repository
        $this->userRepository->save($user);

        // Return DTO
        return new CreateUserOutput(
            id: $user->getId()->getValue(),
            name: $user->getName(),
            email: $user->getEmail(),
            status: $user->getStatus()->value,
            currentBorrowCount: $user->getCurrentBorrowCount(),
            overdueFees: $user->getOverdueFees()
        );
    }
}