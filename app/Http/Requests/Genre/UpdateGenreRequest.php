<?php

declare(strict_types=1);

namespace App\Http\Requests\Genre;

class UpdateGenreRequest extends StoreGenreRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('genre'));
    }
}
