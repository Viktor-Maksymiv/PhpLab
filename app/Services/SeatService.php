<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Seat;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SeatService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Seat::with('hall')
            ->orderBy('hall_id')
            ->orderBy('row_number')
            ->orderBy('seat_number')
            ->paginate($perPage);
    }

    public function details(Seat $seat): Seat
    {
        return $seat->load('hall');
    }

    public function create(array $data): Seat
    {
        return Seat::create($data)->load('hall');
    }

    public function update(Seat $seat, array $data): Seat
    {
        $seat->update($data);

        return $seat->load('hall');
    }

    public function delete(Seat $seat): void
    {
        $seat->delete();
    }
}
