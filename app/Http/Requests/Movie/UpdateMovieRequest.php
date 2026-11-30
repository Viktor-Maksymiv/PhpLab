<?php

declare(strict_types=1);

namespace App\Http\Requests\Movie;

class UpdateMovieRequest extends StoreMovieRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('movie'));
    }
}
