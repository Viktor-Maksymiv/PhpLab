<?php

declare(strict_types=1);

namespace App\Http\Requests\Ticket;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Ticket::class);
    }

    public function rules(): array
    {
        $user = $this->user();

        return [
            'order_id' => [
                'required',
                'integer',
                Rule::exists('orders', 'id')->where(function ($query) use ($user) {
                    if (! $user->isStaff()) {
                        $query->where('user_id', $user->id);
                    }
                }),
            ],
            'showtime_id' => ['required', 'integer', 'exists:showtimes,id'],
            'seat_id' => [
                'required',
                'integer',
                'exists:seats,id',
                Rule::unique('tickets', 'seat_id')
                    ->where('showtime_id', $this->input('showtime_id'))
                    ->ignore($this->route('ticket')?->id),
            ],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'in:reserved,paid,used,refunded'],
        ];
    }
}
