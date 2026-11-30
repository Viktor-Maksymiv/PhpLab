<?php

declare(strict_types=1);

namespace App\Http\Requests\Order;

class UpdateOrderRequest extends StoreOrderRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('order'));
    }
}
