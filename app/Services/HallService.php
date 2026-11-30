<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Hall;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class HallService
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Hall::query()->withCount('seats')->orderBy('name')->paginate($perPage);
    }

    public function details(Hall $hall): Hall
    {
        return $hall->load('seats');
    }

    public function withSeatCount(Hall $hall): Hall
    {
        return $hall->loadCount('seats');
    }

    public function create(array $data): Hall
    {
        return Hall::create($data);
    }

    public function update(Hall $hall, array $data): Hall
    {
        $hall->update($data);

        return $hall;
    }

    public function delete(Hall $hall): void
    {
        $hall->delete();
    }
}
