<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $permissions = [
            'category.view', 'category.create', 'category.update', 'category.delete',
            'brand.view', 'brand.create', 'brand.update', 'brand.delete',
            'product.view', 'product.create', 'product.update', 'product.delete',
            'order.view', 'order.update', 'order.manage',
            'user.view', 'user.update', 'user.delete',
            'coupon.view', 'coupon.create', 'coupon.update', 'coupon.delete',
            'report.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Admin gets everything
        $adminRole->syncPermissions($permissions);

        // Customer gets no admin permissions (relies on ownership checks in Policies instead)
        $customerRole->syncPermissions([]);
    }
}