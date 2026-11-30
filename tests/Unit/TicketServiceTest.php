<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\TicketService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class TicketServiceTest extends TestCase
{
    public function test_discount_is_applied_to_ticket_price(): void
    {
        $service = new TicketService;

        $this->assertSame(170.0, $service->calculateDiscountedPrice(200.0, 15.0));
    }

    public function test_zero_discount_keeps_price(): void
    {
        $service = new TicketService;

        $this->assertSame(180.5, $service->calculateDiscountedPrice(180.5, 0.0));
    }

    public function test_full_discount_makes_ticket_free(): void
    {
        $service = new TicketService;

        $this->assertSame(0.0, $service->calculateDiscountedPrice(150.0, 100.0));
    }

    public function test_discount_above_hundred_percent_is_rejected(): void
    {
        $service = new TicketService;

        $this->expectException(InvalidArgumentException::class);

        $service->calculateDiscountedPrice(150.0, 150.0);
    }

    public function test_negative_discount_is_rejected(): void
    {
        $service = new TicketService;

        $this->expectException(InvalidArgumentException::class);

        $service->calculateDiscountedPrice(150.0, -5.0);
    }
}
