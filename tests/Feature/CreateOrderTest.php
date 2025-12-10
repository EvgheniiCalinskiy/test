<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CreateOrderTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_creates_order_with_items_and_tags(): void
    {
        $user = User::factory()->create();
        Tag::factory()->create(['name' => 'Vip', 'slug' => 'vip']);
        Tag::factory()->create(['name' => 'Urgent', 'slug' => 'slug']);

        $payload = [
            "items" => [
                [
                    "product_name" => "test product 1",
                    "quantity" => 1,
                    "price" => 1200.50
                ],
                [
                    "product_name" => "test product 2",
                    "quantity" => 1,
                    "price" => 1200.50
                ]
            ],
            "tags" => ["Vip", "Urgent"]
        ];

        $response = $this->actingAs($user)
            ->postJson('/api/v1/orders', $payload)
            ->assertStatus(201)
            ->assertJsonStructure([
                'order_number',
                'status',
                'total_amount',
                'items',
                'tags'
            ]);

        $orderNumber = $response['order_number'];

        $order = Order::where('order_number', $orderNumber)->first();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'total_amount' => 2401.00,
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_name' => 'test product 1',
            'quantity' => 1,
            'price' => 1200.50
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_name' => 'test product 2',
            'quantity' => 1,
            'price' => 1200.50
        ]);

        $this->assertDatabaseCount('order_tag_pivot', 2);

        $this->assertDatabaseHas('order_tag_pivot', [
            'order_id' => $order->id,
            'tag_id' => Tag::where('name', 'Vip')->first()->id
        ]);

        $this->assertDatabaseHas('order_tag_pivot', [
            'order_id' => $order->id,
            'tag_id' => Tag::where('name', 'Urgent')->first()->id
        ]);

    }

    #[Test]
    public function it_validates_invalid_order_request()
    {
        $user = User::factory()->create();

        $payload = [
            "items" => [],
            "tags" => []
        ];

        $this->actingAs($user)
            ->postJson('/api/v1/orders', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['items']);
    }
}
