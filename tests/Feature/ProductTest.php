<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Tests\TestCase;

class ProductTest extends TestCase
{
    public function test_admin_can_create_product(): void
    {
        $this->actingAsAdmin();
        $category = Category::factory()->create();
        $brand = Brand::factory()->create();

        $response = $this->postJson('/api/admin/products', [
            'category_id' => $category->id,
            'brand_id'    => $brand->id,
            'name'        => 'Wireless Mouse',
            'description' => 'A great mouse',
            'price'       => 29.99,
            'stock'       => 50,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Wireless Mouse');

        $this->assertDatabaseHas('products', ['name' => 'Wireless Mouse', 'stock' => 50]);
    }

    public function test_guest_can_view_product_detail_by_slug(): void
    {
        $product = Product::factory()->create(['status' => true]);

        $response = $this->getJson("/api/products/{$product->slug}");

        $response->assertStatus(200)
            ->assertJsonPath('data.slug', $product->slug);
    }

    public function test_product_search_filters_by_category(): void
    {
        $categoryA = Category::factory()->create();
        $categoryB = Category::factory()->create();

        Product::factory()->count(2)->create(['category_id' => $categoryA->id, 'status' => true]);
        Product::factory()->count(3)->create(['category_id' => $categoryB->id, 'status' => true]);

        $response = $this->getJson("/api/products?category_id={$categoryA->id}");

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data.data');
    }

    public function test_product_stock_cannot_go_negative_on_manual_update(): void
    {
        $this->actingAsAdmin();
        $product = Product::factory()->create(['stock' => 10]);

        $response = $this->postJson("/api/admin/products/{$product->id}", [
            'stock' => -5,
        ]);

        $response->assertStatus(422);
    }

    public function test_non_admin_cannot_update_product(): void
    {
        $this->actingAsCustomer();
        $product = Product::factory()->create();

        $response = $this->postJson("/api/admin/products/{$product->id}", ['name' => 'Hacked']);

        $response->assertStatus(403);
    }
}