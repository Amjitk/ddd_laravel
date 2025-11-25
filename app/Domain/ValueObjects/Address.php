<?php

namespace App\Domain\ValueObjects;

use InvalidArgumentException;

final readonly class Address
{
    public function __construct(
        public string $street,
        public string $city,
        public string $state,
        public string $postalCode,
        public string $country,
    ) {
        $this->validate();
    }

    private function validate(): void
    {
        if (empty(trim($this->street))) {
            throw new InvalidArgumentException('Street cannot be empty');
        }

        if (empty(trim($this->city))) {
            throw new InvalidArgumentException('City cannot be empty');
        }

        if (empty(trim($this->state))) {
            throw new InvalidArgumentException('State cannot be empty');
        }

        if (empty(trim($this->postalCode))) {
            throw new InvalidArgumentException('Postal code cannot be empty');
        }

        if (empty(trim($this->country))) {
            throw new InvalidArgumentException('Country cannot be empty');
        }
    }

    public static function fromArray(array $data): self
    {
        return new self(
            street: $data['street'] ?? '',
            city: $data['city'] ?? '',
            state: $data['state'] ?? '',
            postalCode: $data['postal_code'] ?? '',
            country: $data['country'] ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'street' => $this->street,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postalCode,
            'country' => $this->country,
        ];
    }

    public function toString(): string
    {
        return sprintf(
            '%s, %s, %s %s, %s',
            $this->street,
            $this->city,
            $this->state,
            $this->postalCode,
            $this->country
        );
    }

    public function equals(Address $other): bool
    {
        return $this->street === $other->street
            && $this->city === $other->city
            && $this->state === $other->state
            && $this->postalCode === $other->postalCode
            && $this->country === $other->country;
    }

    public function withStreet(string $street): self
    {
        return new self(
            street: $street,
            city: $this->city,
            state: $this->state,
            postalCode: $this->postalCode,
            country: $this->country,
        );
    }

    public function withCity(string $city): self
    {
        return new self(
            street: $this->street,
            city: $city,
            state: $this->state,
            postalCode: $this->postalCode,
            country: $this->country,
        );
    }
}
