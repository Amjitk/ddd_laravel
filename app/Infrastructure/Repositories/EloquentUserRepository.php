<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\User as UserEntity;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Models\User as UserModel;
use DateTimeImmutable;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function all(): array
    {
        return UserModel::all()->map(fn($model) => $this->toDomain($model))->toArray();
    }

    public function find(int $id): ?UserEntity
    {
        $model = UserModel::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function create(UserEntity $user): UserEntity
    {
        $data = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => $user->password,
        ];

        if ($user->address) {
            $data = array_merge($data, [
                'street' => $user->address->street,
                'city' => $user->address->city,
                'state' => $user->address->state,
                'postal_code' => $user->address->postalCode,
                'country' => $user->address->country,
            ]);
        }

        $model = UserModel::create($data);

        return $this->toDomain($model);
    }

    public function update(UserEntity $user): UserEntity
    {
        $model = UserModel::findOrFail($user->id);

        $data = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => $user->password,
        ];

        if ($user->address) {
            $data = array_merge($data, [
                'street' => $user->address->street,
                'city' => $user->address->city,
                'state' => $user->address->state,
                'postal_code' => $user->address->postalCode,
                'country' => $user->address->country,
            ]);
        }

        $model->update($data);

        return $this->toDomain($model->fresh());
    }

    public function delete(int $id): bool
    {
        $model = UserModel::findOrFail($id);
        return $model->delete();
    }

    private function toDomain(UserModel $model): UserEntity
    {
        $address = null;
        if ($model->street && $model->city && $model->state && $model->postal_code && $model->country) {
            $address = new \App\Domain\ValueObjects\Address(
                street: $model->street,
                city: $model->city,
                state: $model->state,
                postalCode: $model->postal_code,
                country: $model->country,
            );
        }

        return new UserEntity(
            id: $model->id,
            name: $model->name,
            email: $model->email,
            password: $model->password,
            address: $address,
            createdAt: $model->created_at ? new DateTimeImmutable($model->created_at->toDateTimeString()) : null,
            updatedAt: $model->updated_at ? new DateTimeImmutable($model->updated_at->toDateTimeString()) : null,
        );
    }
}
