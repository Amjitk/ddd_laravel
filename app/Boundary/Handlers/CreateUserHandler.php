<?php

namespace App\Boundary\Handlers;

use App\Boundary\Commands\CreateUserCommand;
use App\Boundary\Presenters\UserPresenter;
use App\Domain\Entities\User;
use App\Domain\ValueObjects\Address;
use App\Domain\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class CreateUserHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private UserPresenter $presenter
    ) {}

    public function handle(CreateUserCommand $command): array
    {
        $user = User::create(
            name: $command->name,
            email: $command->email,
            password: Hash::make($command->password),
            address: $command->address ? Address::fromArray($command->address) : null,
        );

        $createdUser = $this->userRepository->create($user);
        return $this->presenter->present($createdUser);
    }
}
