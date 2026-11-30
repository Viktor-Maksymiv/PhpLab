<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Ticket;

class ReportService
{
    public function salesSummary(): array
    {
        $paid = Ticket::query()->where('status', 'paid');

        return [
            'tickets_total' => Ticket::query()->count(),
            'tickets_paid' => $paid->count(),
            'revenue' => (float) $paid->sum('price'),
        ];
    }
}
