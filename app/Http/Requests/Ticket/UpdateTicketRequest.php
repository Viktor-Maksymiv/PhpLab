<?php

declare(strict_types=1);

namespace App\Http\Requests\Ticket;

class UpdateTicketRequest extends StoreTicketRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('ticket'));
    }
}
