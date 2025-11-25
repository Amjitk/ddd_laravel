<?php

namespace App\Boundary\Commands;

class DeleteUserCommand
{
    public function __construct(
        public readonly int $id,
    ) {}
}
