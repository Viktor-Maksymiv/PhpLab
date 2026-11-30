<?php

declare(strict_types=1);

namespace App\Http\Requests\Hall;

class UpdateHallRequest extends StoreHallRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('hall'));
    }
}
