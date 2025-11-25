<?php

namespace App\Boundary\Presenters;

use App\Domain\Entities\User;

class UserPresenter
{
    public function present(User $user): array
    {
        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'created_at' => $user->createdAt?->format('c'),
            'updated_at' => $user->updatedAt?->format('c'),
        ];

        if ($user->address) {
            $data['address'] = $user->address->toArray();
        }

        return $data;
    }

    public function presentCollection(array $users): array
    {
        return array_map(fn ($user) => $this->present($user), $users);
    }
}
