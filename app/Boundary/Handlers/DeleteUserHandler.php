<?php

namespace App\Boundary\Handlers;

use App\Boundary\Commands\DeleteUserCommand;
use App\Domain\Repositories\UserRepositoryInterface;

class DeleteUserHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function handle(DeleteUserCommand $command): bool
    {
        $user = $this->userRepository->find($command->id);

        if (!$user) {
            throw new \Exception('User not found');
        }

        return $this->userRepository->delete($command->id);
    }
}
