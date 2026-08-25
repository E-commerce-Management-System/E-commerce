<?php

namespace Tests\Feature;

use App\Models\Product;
use Tests\TestCase;

class CartTest extends TestCase
{
    public function test_customer_can_add_product_to_cart(): void
{
    $this->actingAsCustomer();
    $product = Product::factory()->create(['stock' => 10, 'status' => true, 'price' => 20]);

    $response = $this->postJson('/api/customer/cart', [
        'product_id' => $product->id,
        'quantity'   => 2,
    ]);

    $response->assertStatus(201)  // ← កែពី 200 ទៅ 201
        ->assertJsonCount(1, 'data.items');
}

    public function test_adding_more_than_available_stock_fails(): void
    {
        $this->actingAsCustomer();
        $product = Product::factory()->create(['stock' => 3, 'status' => true]);

        $response = $this->postJson('/api/customer/cart', [
            'product_id' => $product->id,
            'quantity'   => 5,
        ]);

        $response->assertStatus(422);
    }

    public function test_customer_can_update_cart_item_quantity(): void
    {
        $this->actingAsCustomer();
        $product = Product::factory()->create(['stock' => 10, 'status' => true]);

        $this->postJson('/api/customer/cart', ['product_id' => $product->id, 'quantity' => 1]);
        $cart = $this->getJson('/api/customer/cart')->json('data');
        $itemId = $cart['items'][0]['id'];

        $response = $this->putJson("/api/customer/cart/{$itemId}", ['quantity' => 3]);

        $response->assertStatus(200)
            ->assertJsonPath('data.items.0.quantity', 3);
    }

    public function test_customer_can_clear_cart(): void
    {
        $this->actingAsCustomer();
        $product = Product::factory()->create(['stock' => 10, 'status' => true]);
        $this->postJson('/api/customer/cart', ['product_id' => $product->id, 'quantity' => 1]);

        $response = $this->postJson('/api/customer/cart/clear');

        $response->assertStatus(200)
            ->assertJsonCount(0, 'data.items');
    }

    public function test_guest_cannot_access_cart(): void
    {
        $response = $this->getJson('/api/customer/cart');

        $response->assertStatus(401);
    }
}