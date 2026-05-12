<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_create_order_from_cart(): void
    {
        $product = Product::factory()->create([
            'name' => 'Laptop',
            'price' => 999.99,
        ]);

        $this->postJson('/api/cart', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertCreated();

        $this->postJson('/api/orders')
            ->assertCreated()
            ->assertJsonPath('message', 'Order created successfully')
            ->assertJsonPath('total', '1999.98')
            ->assertJsonPath('status', 'pending');

        $this->assertDatabaseHas('orders', [
            'total' => 1999.98,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'product_name' => 'Laptop',
            'quantity' => 2,
            'subtotal' => 1999.98,
        ]);

        $this->getJson('/api/cart')
            ->assertOk()
            ->assertJsonPath('items', [])
            ->assertJsonPath('total_price', 0);
    }

    public function test_order_requires_items_in_cart(): void
    {
        $this->postJson('/api/orders')
            ->assertStatus(400)
            ->assertJsonPath('message', 'Cart is empty');
    }
}
