<?php

namespace Tests\Feature;

use App\Models\Product;
use Tests\TestCase;

class OrderTest extends TestCase
{
    protected function addAddress(): void
    {
        $this->postJson('/api/customer/addresses', [
            'receiver_name'  => 'John Doe',
            'receiver_phone' => '012345678',
            'province'       => 'Phnom Penh',
            'district'       => 'Chamkarmon',
            'commune'        => 'Tonle Bassac',
            'village'        => 'Village 5',
        ]);
    }

    public function test_customer_can_checkout_with_items_in_cart(): void
    {
        $this->actingAsCustomer();
        $this->addAddress();

        $product = Product::factory()->create(['stock' => 10, 'status' => true, 'price' => 25]);
        $this->postJson('/api/customer/cart', ['product_id' => $product->id, 'quantity' => 2]);

        $response = $this->postJson('/api/customer/orders', ['shipping_fee' => 5]);

        $response->assertStatus(201)
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonCount(1, 'data.items');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 8]);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_checkout_with_empty_cart_fails(): void
    {
        $this->actingAsCustomer();
        $this->addAddress();

        $response = $this->postJson('/api/customer/orders', []);

        $response->assertStatus(422)->assertJsonValidationErrors(['cart']);
    }

    public function test_checkout_without_any_address_fails(): void
    {
        $this->actingAsCustomer();

        $product = Product::factory()->create(['stock' => 10, 'status' => true]);
        $this->postJson('/api/customer/cart', ['product_id' => $product->id, 'quantity' => 1]);

        $response = $this->postJson('/api/customer/orders', []);

        $response->assertStatus(422);
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $this->actingAsCustomer();
        $this->addAddress();
        $product = Product::factory()->create(['stock' => 10, 'status' => true]);
        $this->postJson('/api/customer/cart', ['product_id' => $product->id, 'quantity' => 1]);
        $order = $this->postJson('/api/customer/orders', [])->json('data');

        $this->actingAsCustomer(); // switch to a different customer

        $response = $this->getJson("/api/customer/orders/{$order['id']}");

        $response->assertStatus(404);
    }

    public function test_admin_can_transition_order_status_in_valid_sequence(): void
    {
        $this->actingAsCustomer();
        $this->addAddress();
        $product = Product::factory()->create(['stock' => 10, 'status' => true]);
        $this->postJson('/api/customer/cart', ['product_id' => $product->id, 'quantity' => 1]);
        $order = $this->postJson('/api/customer/orders', [])->json('data');

        $this->actingAsAdmin();

        $this->putJson("/api/admin/orders/{$order['id']}/status", ['status' => 'paid'])->assertStatus(200);
        $this->putJson("/api/admin/orders/{$order['id']}/status", ['status' => 'processing'])->assertStatus(200);
        $this->putJson("/api/admin/orders/{$order['id']}/status", ['status' => 'shipping'])->assertStatus(200);

        $response = $this->putJson("/api/admin/orders/{$order['id']}/status", ['status' => 'delivered']);
        $response->assertStatus(200)->assertJsonPath('data.status', 'delivered');
    }

    public function test_invalid_status_transition_is_rejected(): void
    {
        $this->actingAsCustomer();
        $this->addAddress();
        $product = Product::factory()->create(['stock' => 10, 'status' => true]);
        $this->postJson('/api/customer/cart', ['product_id' => $product->id, 'quantity' => 1]);
        $order = $this->postJson('/api/customer/orders', [])->json('data');

        $this->actingAsAdmin();

        $response = $this->putJson("/api/admin/orders/{$order['id']}/status", ['status' => 'delivered']);

        $response->assertStatus(422);
    }

    public function test_cancelling_order_restocks_product(): void
    {
        $this->actingAsCustomer();
        $this->addAddress();
        $product = Product::factory()->create(['stock' => 10, 'status' => true]);
        $this->postJson('/api/customer/cart', ['product_id' => $product->id, 'quantity' => 3]);
        $order = $this->postJson('/api/customer/orders', [])->json('data');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 7]);

        $this->postJson("/api/customer/orders/{$order['id']}/cancel")->assertStatus(200);

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 10]);
    }
}