<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendTicketCreatedNotificationJob;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class TicketService
{
    public function paginateFor(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return Ticket::with(['showtime.movie', 'seat.hall'])
            ->when(! $user->isStaff(), fn ($query) => $query->where('user_id', $user->id))
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function details(Ticket $ticket): Ticket
    {
        return $ticket->load(['order.customer', 'showtime.movie', 'showtime.hall', 'seat']);
    }

    public function create(array $data, User $author): Ticket
    {
        $ticket = DB::transaction(function () use ($data, $author) {
            $ticket = Ticket::create($data + [
                'qr_code' => 'QR-'.Str::upper(Str::random(8)),
                'user_id' => $author->id,
            ]);

            $this->syncOrderTotal((int) $ticket->order_id);

            return $ticket;
        });

        SendTicketCreatedNotificationJob::dispatch($ticket);

        return $ticket->load(['showtime.movie', 'seat']);
    }

    public function update(Ticket $ticket, array $data): Ticket
    {
        return DB::transaction(function () use ($ticket, $data) {
            $oldOrderId = (int) $ticket->order_id;

            $ticket->update($data);

            $this->syncOrderTotal($oldOrderId);
            $this->syncOrderTotal((int) $ticket->order_id);

            return $ticket->load(['showtime.movie', 'seat']);
        });
    }

    public function delete(Ticket $ticket): void
    {
        DB::transaction(function () use ($ticket) {
            $orderId = (int) $ticket->order_id;

            $ticket->delete();

            $this->syncOrderTotal($orderId);
        });
    }

    public function calculateDiscountedPrice(float $price, float $discountPercent): float
    {
        if ($discountPercent < 0 || $discountPercent > 100) {
            throw new InvalidArgumentException('Знижка має бути в межах від 0 до 100 відсотків.');
        }

        return round($price * (1 - $discountPercent / 100), 2);
    }

    private function syncOrderTotal(int $orderId): void
    {
        Order::query()->whereKey($orderId)->update([
            'total_amount' => Ticket::query()->where('order_id', $orderId)->sum('price'),
        ]);
    }
}
