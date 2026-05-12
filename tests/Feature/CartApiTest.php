<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_add_products_and_view_cart_totals(): void
    {
        $product = Product::factory()->create([
            'name' => 'Laptop',
            'price' => 999.99,
        ]);

        $response = $this->postJson('/api/cart', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('items.0.product_id', $product->id)
            ->assertJsonPath('items.0.name', 'Laptop')
            ->assertJsonPath('items.0.price', 999.99)
            ->assertJsonPath('items.0.quantity', 2)
            ->assertJsonPath('items.0.subtotal', 1999.98)
            ->assertJsonPath('total_items', 1)
            ->assertJsonPath('total_quantity', 2)
            ->assertJsonPath('total_price', 1999.98);

        $this->getJson('/api/cart')
            ->assertOk()
            ->assertJsonPath('items.0.quantity', 2)
            ->assertJsonPath('total_price', 1999.98);
    }

    public function test_customer_can_update_product_quantity(): void
    {
        $product = Product::factory()->create([
            'price' => 29.99,
        ]);

        $this->postJson('/api/cart', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->putJson("/api/cart/{$product->id}", [
            'quantity' => 3,
        ])
            ->assertOk()
            ->assertJsonPath('items.0.quantity', 3)
            ->assertJsonPath('items.0.subtotal', 89.97)
            ->assertJsonPath('total_quantity', 3)
            ->assertJsonPath('total_price', 89.97);
    }

    public function test_customer_can_remove_product_from_cart(): void
    {
        $product = Product::factory()->create();

        $this->postJson('/api/cart', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->deleteJson("/api/cart/{$product->id}")
            ->assertOk()
            ->assertJsonPath('items', [])
            ->assertJsonPath('total_items', 0)
            ->assertJsonPath('total_quantity', 0)
            ->assertJsonPath('total_price', 0);
    }

    public function test_quantity_must_be_greater_than_zero(): void
    {
        $product = Product::factory()->create();

        $this->postJson('/api/cart', [
            'product_id' => $product->id,
            'quantity' => 0,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');

        $this->putJson("/api/cart/{$product->id}", [
            'quantity' => 0,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');
    }
}
