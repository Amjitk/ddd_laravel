<?php

namespace App\Boundary\Handlers;

use App\Boundary\Commands\UpdateUserCommand;
use App\Boundary\Presenters\UserPresenter;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Domain\ValueObjects\Address;
use Illuminate\Support\Facades\Hash;

class UpdateUserHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private UserPresenter $presenter
    ) {}

    public function handle(UpdateUserCommand $command): array
    {
        $user = $this->userRepository->find($command->id);

        if (!$user) {
            throw new \Exception('User not found');
        }

        $updatedUser = $user->withUpdatedData(
            name: $command->name,
            email: $command->email,
            password: $command->password ? Hash::make($command->password) : null,
            address: $command->address ? Address::fromArray($command->address) : null,
        );

        $result = $this->userRepository->update($updatedUser);
        return $this->presenter->present($result);
    }
}
