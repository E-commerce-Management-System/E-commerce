<?php

namespace Tests\Feature;

use App\Models\Category;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    public function test_admin_can_create_category(): void
    {
        $this->actingAsAdmin();

        $response = $this->postJson('/api/admin/categories', [
            'name' => 'Electronics',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Electronics');

        $this->assertDatabaseHas('categories', ['name' => 'Electronics']);
    }

    public function test_customer_cannot_create_category(): void
    {
        $this->actingAsCustomer();

        $response = $this->postJson('/api/admin/categories', ['name' => 'Electronics']);

        $response->assertStatus(403);
    }

    public function test_guest_cannot_create_category(): void
    {
        $response = $this->postJson('/api/admin/categories', ['name' => 'Electronics']);

        $response->assertStatus(401);
    }

    public function test_guest_can_view_public_category_list(): void
    {
        Category::factory()->count(3)->create(['status' => true]);

        $response = $this->getJson('/api/categories');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data.data');
    }

    public function test_public_list_only_shows_active_categories(): void
    {
        Category::factory()->count(2)->create(['status' => true]);
        Category::factory()->create(['status' => false]);

        $response = $this->getJson('/api/categories');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data.data');
    }

    public function test_admin_can_soft_delete_and_restore_category(): void
    {
        $this->actingAsAdmin();
        $category = Category::factory()->create();

        $this->deleteJson("/api/admin/categories/{$category->id}")->assertStatus(200);
        $this->assertSoftDeleted('categories', ['id' => $category->id]);

        $this->postJson("/api/admin/categories/{$category->id}/restore")->assertStatus(200);
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'deleted_at' => null]);
    }

    public function test_category_creation_requires_name(): void
    {
        $this->actingAsAdmin();

        $response = $this->postJson('/api/admin/categories', []);

        $response->assertStatus(422)->assertJsonValidationErrors(['name']);
    }
}