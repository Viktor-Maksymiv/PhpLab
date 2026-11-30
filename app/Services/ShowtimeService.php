<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Showtime;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ShowtimeService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Showtime::with(['movie', 'hall'])->orderBy('start_at')->paginate($perPage);
    }

    public function details(Showtime $showtime): Showtime
    {
        return $showtime->load(['movie.genres', 'hall'])->loadCount('tickets');
    }

    public function create(array $data): Showtime
    {
        return Showtime::create($data)->load(['movie', 'hall']);
    }

    public function update(Showtime $showtime, array $data): Showtime
    {
        $showtime->update($data);

        return $showtime->load(['movie', 'hall']);
    }

    public function delete(Showtime $showtime): void
    {
        $showtime->delete();
    }
}
