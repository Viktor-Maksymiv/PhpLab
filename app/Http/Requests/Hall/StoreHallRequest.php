<?php

declare(strict_types=1);

namespace App\Http\Requests\Hall;

use App\Models\Hall;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHallRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Hall::class);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:50', Rule::unique('halls', 'name')->ignore($this->route('hall')?->id)],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'format' => ['required', 'string', 'in:2D,3D,IMAX,4DX'],
            'rows_count' => ['required', 'integer', 'min:1', 'max:50'],
        ];
    }
}
