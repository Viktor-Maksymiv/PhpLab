<?php

declare(strict_types=1);

namespace App\Http\Requests\Seat;

use App\Models\Seat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSeatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Seat::class);
    }

    public function rules(): array
    {
        return [
            'hall_id' => ['required', 'integer', 'exists:halls,id'],
            'row_number' => ['required', 'integer', 'min:1', 'max:50'],
            'seat_number' => [
                'required',
                'integer',
                'min:1',
                'max:50',
                Rule::unique('seats', 'seat_number')
                    ->where('hall_id', $this->input('hall_id'))
                    ->where('row_number', $this->input('row_number'))
                    ->ignore($this->route('seat')?->id),
            ],
            'type' => ['required', 'string', 'in:standard,vip,sofa'],
        ];
    }
}
