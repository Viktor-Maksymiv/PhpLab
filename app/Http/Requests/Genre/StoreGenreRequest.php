<?php

declare(strict_types=1);

namespace App\Http\Requests\Genre;

use App\Models\Genre;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGenreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Genre::class);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100', Rule::unique('genres', 'name')->ignore($this->route('genre')?->id)],
            'slug' => ['required', 'string', 'max:120', Rule::unique('genres', 'slug')->ignore($this->route('genre')?->id)],
            'description' => ['nullable', 'string'],
        ];
    }
}
