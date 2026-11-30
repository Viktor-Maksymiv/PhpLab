<?php

declare(strict_types=1);

namespace App\Http\Requests\Seat;

class UpdateSeatRequest extends StoreSeatRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('seat'));
    }
}
