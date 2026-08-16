<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Electronics',
            'Fashion',
            'Home & Living',
            'Beauty & Health',
            'Sports & Outdoor',
            'Books & Stationery',
        ];

        foreach ($categories as $name) {
            \App\Models\Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'status' => true]
            );
        }
    }
}
