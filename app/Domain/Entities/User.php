<?php

namespace App\Domain\Entities;

use App\Domain\ValueObjects\Address;
use DateTimeImmutable;

final readonly class User
{
    public function __construct(
        public ?int $id,
        public string $name,
        public string $email,
        public string $password,
        public ?Address $address = null,
        public ?DateTimeImmutable $createdAt = null,
        public ?DateTimeImmutable $updatedAt = null,
    ) {}

    public static function create(
        string $name,
        string $email,
        string $password,
        ?Address $address = null,
    ): self {
        return new self(
            id: null,
            name: $name,
            email: $email,
            password: $password,
            address: $address,
            createdAt: new DateTimeImmutable(),
            updatedAt: new DateTimeImmutable(),
        );
    }

    public function withId(int $id): self
    {
        return new self(
            id: $id,
            name: $this->name,
            email: $this->email,
            password: $this->password,
            address: $this->address,
            createdAt: $this->createdAt,
            updatedAt: $this->updatedAt,
        );
    }

    public function withUpdatedData(
        ?string $name = null,
        ?string $email = null,
        ?string $password = null,
        ?Address $address = null,
    ): self {
        return new self(
            id: $this->id,
            name: $name ?? $this->name,
            email: $email ?? $this->email,
            password: $password ?? $this->password,
            address: $address ?? $this->address,
            createdAt: $this->createdAt,
            updatedAt: new DateTimeImmutable(),
        );
    }
}
