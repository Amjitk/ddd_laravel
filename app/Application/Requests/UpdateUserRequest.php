<?php

namespace App\Application\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $this->route('user'),
            'password' => 'sometimes|string|min:8',
            'address' => 'sometimes|array',
            'address.street' => 'sometimes|string',
            'address.city' => 'sometimes|string',
            'address.state' => 'sometimes|string',
            'address.postal_code' => 'sometimes|string',
            'address.country' => 'sometimes|string',
        ];
    }
}
