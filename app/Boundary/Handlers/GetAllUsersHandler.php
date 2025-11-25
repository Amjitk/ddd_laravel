<?php

namespace App\Boundary\Handlers;

use App\Boundary\Commands\GetAllUsersCommand;
use App\Boundary\Presenters\UserPresenter;
use App\Domain\Repositories\UserRepositoryInterface;

class GetAllUsersHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private UserPresenter $presenter
    ) {}

    public function handle(GetAllUsersCommand $command): array
    {
        $users = $this->userRepository->all();
        return $this->presenter->presentCollection($users);
    }
}
