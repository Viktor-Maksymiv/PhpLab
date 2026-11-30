<?php

declare(strict_types=1);

namespace App\Http\Requests\Showtime;

class UpdateShowtimeRequest extends StoreShowtimeRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('showtime'));
    }
}
