<?php

namespace App\Boundary\Handlers;

use App\Boundary\Commands\GetUserCommand;
use App\Boundary\Presenters\UserPresenter;
use App\Domain\Repositories\UserRepositoryInterface;

class GetUserHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private UserPresenter $presenter
    ) {}

    public function handle(GetUserCommand $command): ?array
    {
        $user = $this->userRepository->find($command->id);
        return $user ? $this->presenter->present($user) : null;
    }
}
