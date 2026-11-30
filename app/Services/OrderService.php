<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendOrderPaidNotificationJob;
use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function paginateFor(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return Order::with(['customer', 'showtime.movie', 'tickets', 'payment'])
            ->withCount('tickets')
            ->when(! $user->isStaff(), fn ($query) => $query->where('user_id', $user->id))
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function details(Order $order): Order
    {
        return $order->load(['customer', 'showtime.movie', 'showtime.hall', 'tickets.seat', 'payment']);
    }

    public function create(array $data, User $author): Order
    {
        $data['user_id'] = $author->isStaff() ? ($data['user_id'] ?? $author->id) : $author->id;

        return Order::create($data + [
            'total_amount' => 0,
            'expires_at' => now()->addMinutes(10),
        ])->load(['customer', 'showtime.movie']);
    }

    public function update(Order $order, array $data, User $actor): Order
    {
        if (! $actor->isStaff() || empty($data['user_id'])) {
            unset($data['user_id']);
        }

        $order->update($data);

        return $this->details($order);
    }

    public function delete(Order $order): void
    {
        $order->delete();
    }

    public function pay(Order $order, string $method): Order
    {
        DB::transaction(function () use ($order, $method) {
            $order->payment()->updateOrCreate([], [
                'amount' => $order->total_amount,
                'method' => $method,
                'transaction_id' => 'TX-'.Str::upper(Str::random(10)),
                'paid_at' => now(),
                'status' => 'success',
            ]);

            $order->update(['status' => 'paid']);
        });

        SendOrderPaidNotificationJob::dispatch($order);

        return $order->load('payment');
    }
}
