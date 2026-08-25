<?php

namespace Tests\Feature;

use App\Models\Product;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    protected function createOrderAsCustomer(): array
    {
        $this->postJson('/api/customer/addresses', [
            'receiver_name'  => 'Jane Doe',
            'receiver_phone' => '098765432',
            'province'       => 'Phnom Penh',
            'district'       => 'Daun Penh',
            'commune'        => 'Wat Phnom',
            'village'        => 'Village 1',
        ]);

        $product = Product::factory()->create(['stock' => 10, 'status' => true, 'price' => 40]);
        $this->postJson('/api/customer/cart', ['product_id' => $product->id, 'quantity' => 1]);

        return $this->postJson('/api/customer/orders', [])->json('data');
    }

    public function test_customer_can_initiate_cash_on_delivery_payment(): void
    {
        $this->actingAsCustomer();
        $order = $this->createOrderAsCustomer();

        $response = $this->postJson('/api/customer/payments', [
            'order_id' => $order['id'],
            'method'   => 'cash_on_delivery',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.method', 'cash_on_delivery')
            ->assertJsonPath('data.reference', null)
            ->assertJsonPath('data.status', 'pending');
    }

    public function test_customer_can_initiate_aba_payment_with_reference(): void
    {
        $this->actingAsCustomer();
        $order = $this->createOrderAsCustomer();

        $response = $this->postJson('/api/customer/payments', [
            'order_id' => $order['id'],
            'method'   => 'aba',
        ]);

        $response->assertStatus(201);
        $this->assertNotNull($response->json('data.reference'));
    }

    public function test_cannot_initiate_duplicate_payment_for_same_order(): void
    {
        $this->actingAsCustomer();
        $order = $this->createOrderAsCustomer();

        $this->postJson('/api/customer/payments', ['order_id' => $order['id'], 'method' => 'aba']);

        $response = $this->postJson('/api/customer/payments', ['order_id' => $order['id'], 'method' => 'cash_on_delivery']);

        $response->assertStatus(422)->assertJsonValidationErrors(['order_id']);
    }

    public function test_admin_can_mark_payment_as_paid_and_order_status_syncs(): void
    {
        $this->actingAsCustomer();
        $order = $this->createOrderAsCustomer();
        $payment = $this->postJson('/api/customer/payments', ['order_id' => $order['id'], 'method' => 'aba'])->json('data');

        $this->actingAsAdmin();

        $response = $this->putJson("/api/admin/payments/{$payment['id']}/mark-paid", []);

        $response->assertStatus(200)->assertJsonPath('data.status', 'paid');

        $this->assertDatabaseHas('orders', ['id' => $order['id'], 'status' => 'paid']);
    }

    public function test_only_paid_payments_can_be_refunded(): void
    {
        $this->actingAsCustomer();
        $order = $this->createOrderAsCustomer();
        $payment = $this->postJson('/api/customer/payments', ['order_id' => $order['id'], 'method' => 'aba'])->json('data');

        $this->actingAsAdmin();

        $response = $this->putJson("/api/admin/payments/{$payment['id']}/refund", []);

        $response->assertStatus(422);
    }

    public function test_non_admin_cannot_mark_payment_as_paid(): void
    {
        $this->actingAsCustomer();
        $order = $this->createOrderAsCustomer();
        $payment = $this->postJson('/api/customer/payments', ['order_id' => $order['id'], 'method' => 'aba'])->json('data');

        $response = $this->putJson("/api/admin/payments/{$payment['id']}/mark-paid", []);

        $response->assertStatus(403);
    }
}