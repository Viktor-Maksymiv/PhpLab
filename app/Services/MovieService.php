<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Movie;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class MovieService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Movie::with('genres')->orderByDesc('id')->paginate($perPage);
    }

    public function details(Movie $movie): Movie
    {
        return $movie->load(['genres', 'showtimes.hall']);
    }

    public function create(array $data): Movie
    {
        return DB::transaction(function () use ($data) {
            $movie = Movie::create(Arr::except($data, ['genres']));
            $movie->genres()->sync($data['genres'] ?? []);

            return $movie->load('genres');
        });
    }

    public function update(Movie $movie, array $data): Movie
    {
        return DB::transaction(function () use ($movie, $data) {
            $movie->update(Arr::except($data, ['genres']));
            $movie->genres()->sync($data['genres'] ?? []);

            return $movie->load('genres');
        });
    }

    public function delete(Movie $movie): void
    {
        DB::transaction(function () use ($movie) {
            $movie->genres()->detach();
            $movie->delete();
        });
    }
}
