<?php

declare(strict_types=1);

namespace App\Http\Requests\Showtime;

use App\Models\Showtime;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShowtimeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Showtime::class);
    }

    protected function prepareForValidation(): void
    {
        $value = $this->input('start_at');

        if (is_string($value) && strtotime($value) !== false) {
            $this->merge(['start_at' => date('Y-m-d H:i:s', strtotime($value))]);
        }
    }

    public function rules(): array
    {
        return [
            'movie_id' => ['required', 'integer', 'exists:movies,id'],
            'hall_id' => ['required', 'integer', 'exists:halls,id'],
            'start_at' => [
                'required',
                'date',
                Rule::unique('showtimes', 'start_at')
                    ->where('hall_id', $this->input('hall_id'))
                    ->ignore($this->route('showtime')?->id),
            ],
            'base_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'in:scheduled,cancelled,finished'],
        ];
    }
}
