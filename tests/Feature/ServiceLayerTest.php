<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendOrderPaidNotificationJob;
use App\Models\Genre;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ServiceLayerTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_reports_ok(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'OK');
    }

    public function test_movie_is_created_with_genres_atomically(): void
    {
        $genres = Genre::factory()->count(2)->create();

        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));

        $response = $this->postJson('/api/v1/movies', [
            'title' => 'Транзакційний фільм',
            'duration_minutes' => 120,
            'age_rating' => '12+',
            'release_date' => '2024-05-01',
            'genres' => $genres->pluck('id')->all(),
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseCount('genre_movie', 2);
    }

    public function test_paying_order_via_web_dispatches_job(): void
    {
        Queue::fake();

        $user = User::factory()->create(['role' => 'customer']);
        $order = Order::factory()->create(['user_id' => $user->id, 'status' => 'pending', 'total_amount' => 200]);

        $this->actingAs($user)
            ->post(route('orders.pay', $order), ['method' => 'card'])
            ->assertRedirect(route('orders.show', $order));

        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'method' => 'card']);

        Queue::assertPushed(SendOrderPaidNotificationJob::class);
    }

    public function test_paying_order_via_api_dispatches_job(): void
    {
        Queue::fake();

        $user = User::factory()->create(['role' => 'customer']);
        $order = Order::factory()->create(['user_id' => $user->id, 'status' => 'pending', 'total_amount' => 200]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/orders/'.$order->id.'/payment', ['method' => 'cash'])
            ->assertStatus(200);

        Queue::assertPushed(SendOrderPaidNotificationJob::class);
    }

    public function test_foreign_user_cannot_pay_order(): void
    {
        Queue::fake();

        $intruder = User::factory()->create(['role' => 'customer']);
        $order = Order::factory()->create(['status' => 'pending']);

        Sanctum::actingAs($intruder);

        $this->postJson('/api/v1/orders/'.$order->id.'/payment', ['method' => 'card'])
            ->assertStatus(403);

        Queue::assertNotPushed(SendOrderPaidNotificationJob::class);
    }

    public function test_sales_report_is_available_only_to_staff(): void
    {
        $this->getJson('/api/v1/reports/sales')->assertStatus(401);

        Sanctum::actingAs(User::factory()->create(['role' => 'customer']));
        $this->getJson('/api/v1/reports/sales')->assertStatus(403);

        Sanctum::actingAs(User::factory()->create(['role' => 'cashier']));
        $this->getJson('/api/v1/reports/sales')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => ['tickets_total', 'tickets_paid', 'revenue']]);
    }

    public function test_sentry_debug_route_is_hidden_outside_local_environment(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/debug/sentry')->assertStatus(404);
    }
}
