<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Genre;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GenreService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Genre::query()->withCount('movies')->orderBy('name')->paginate($perPage);
    }

    public function details(Genre $genre): Genre
    {
        return $genre->loadCount('movies');
    }

    public function create(array $data): Genre
    {
        return Genre::create($data);
    }

    public function update(Genre $genre, array $data): Genre
    {
        $genre->update($data);

        return $genre;
    }

    public function delete(Genre $genre): void
    {
        $genre->delete();
    }
}
