<?php

namespace Tests\Feature;

use App\Enums\OrderStatusEnum;
use App\Events\OrderChangedEvent;
use App\Models\Order;
use App\Models\User;
use Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateOrderTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_updates_order_status_correctly()
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'order_number' => Str::upper(Str::random(10)),
            'status' => 'pending',
            'total_amount' => 1000.00
        ]);

        $payload = ['status' => OrderStatusEnum::delivered->value];

        $this->actingAs($user)
            ->patchJson("/api/v1/orders/{$order->order_number}", $payload);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => OrderStatusEnum::delivered->value,
        ]);
    }

    #[Test]
    public function it_dispatches_order_status_changed_event_when_status_is_updated()
    {
        Event::fake([OrderChangedEvent::class]);

        $user = User::factory()->create();
        $order = Order::factory()->create([
            'order_number' => Str::upper(Str::random(10)),
            'status' => 'pending',
            'total_amount' => 1000.00
        ]);

        $payload = ['status' => 'delivered'];

        $this->actingAs($user)
            ->patchJson("/api/v1/orders/{$order->order_number}", $payload);

        Event::assertDispatched(OrderChangedEvent::class);
    }
}
