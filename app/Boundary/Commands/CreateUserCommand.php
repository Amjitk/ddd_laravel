<?php

namespace App\Boundary\Commands;

class CreateUserCommand
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $password,
        public readonly ?array $address = null,
    ) {}
}
