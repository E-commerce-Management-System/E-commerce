<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Spatie\Permission\Models\Role;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    protected function actingAsAdmin(): User
    {
        $admin = User::factory()->create([
            'status' => \App\Enums\UserStatus::Active->value,
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        $this->actingAs($admin, 'sanctum');

        return $admin;
    }

    protected function actingAsCustomer(): User
    {
        $customer = User::factory()->create([
            'status' => \App\Enums\UserStatus::Active->value,
            'email_verified_at' => now(),
        ]);
        $customer->assignRole('customer');

        $this->actingAs($customer, 'sanctum');

        return $customer;
    }
}