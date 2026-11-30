<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

class UpdateUserRequest extends StoreUserRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('user'));
    }

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'password' => ['nullable', 'string', 'min:8'],
        ]);
    }
}
