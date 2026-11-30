<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendTicketCreatedNotificationJob;
use App\Models\Order;
use App\Models\Seat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TicketCrudRefactoringTest extends TestCase
{
    use RefreshDatabase;

    private function payload(Order $order, Seat $seat): array
    {
        return [
            'order_id' => $order->id,
            'showtime_id' => $order->showtime_id,
            'seat_id' => $seat->id,
            'price' => 180,
            'status' => 'reserved',
        ];
    }

    public function test_api_creates_ticket_updates_order_total_and_dispatches_job(): void
    {
        Queue::fake();

        $user = User::factory()->create(['role' => 'customer']);
        $order = Order::factory()->create(['user_id' => $user->id, 'total_amount' => 0]);
        $seat = Seat::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/tickets', $this->payload($order, $seat));

        $response->assertStatus(201)
            ->assertJsonPath('data.owner_id', $user->id);

        $this->assertDatabaseHas('tickets', ['order_id' => $order->id, 'seat_id' => $seat->id, 'user_id' => $user->id]);
        $this->assertEquals(180.0, (float) $order->fresh()->total_amount);

        Queue::assertPushed(SendTicketCreatedNotificationJob::class);
    }

    public function test_web_and_api_produce_identical_results_through_one_service(): void
    {
        Queue::fake();

        $user = User::factory()->create(['role' => 'customer']);
        $order = Order::factory()->create(['user_id' => $user->id, 'total_amount' => 0]);
        $firstSeat = Seat::factory()->create();
        $secondSeat = Seat::factory()->create();

        $this->actingAs($user)
            ->post('/tickets', $this->payload($order, $firstSeat))
            ->assertRedirect(route('tickets.index'));

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/tickets', $this->payload($order, $secondSeat))
            ->assertStatus(201);

        $this->assertDatabaseCount('tickets', 2);
        $this->assertEquals(360.0, (float) $order->fresh()->total_amount);

        Queue::assertPushed(SendTicketCreatedNotificationJob::class, 2);
    }

    public function test_ticket_cannot_be_created_in_foreign_order(): void
    {
        Queue::fake();

        $user = User::factory()->create(['role' => 'customer']);
        $foreignOrder = Order::factory()->create();
        $seat = Seat::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/tickets', $this->payload($foreignOrder, $seat));

        $response->assertStatus(422)
            ->assertJsonValidationErrors('order_id');

        Queue::assertNotPushed(SendTicketCreatedNotificationJob::class);
    }

    public function test_deleting_ticket_recalculates_order_total(): void
    {
        Queue::fake();

        $user = User::factory()->create(['role' => 'customer']);
        $order = Order::factory()->create(['user_id' => $user->id, 'total_amount' => 0]);
        $seat = Seat::factory()->create();

        Sanctum::actingAs($user);

        $ticketId = $this->postJson('/api/v1/tickets', $this->payload($order, $seat))->json('data.id');

        $this->deleteJson('/api/v1/tickets/'.$ticketId)->assertStatus(204);

        $this->assertEquals(0.0, (float) $order->fresh()->total_amount);
    }
}
