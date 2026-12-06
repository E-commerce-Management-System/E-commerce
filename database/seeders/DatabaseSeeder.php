<?php

namespace Database\Seeders;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
            BrandSeeder::class,
            ProductSeeder::class,
            CatalogSeeder::class, 
        ]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@ecommerce.test'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('Admin@12345'),
                'status'   => UserStatus::Active->value,
                'email_verified_at' => now(),
            ]
        );

        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }
    }
}