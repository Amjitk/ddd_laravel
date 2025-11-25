<?php

namespace App\Boundary\Commands;

class GetUserCommand
{
    public function __construct(
        public readonly int $id,
    ) {}
}
