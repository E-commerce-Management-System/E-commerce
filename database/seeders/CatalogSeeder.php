<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        Category::factory()->count(8)->create();
        Brand::factory()->count(6)->create();

        Product::factory()->count(30)->create();
        Product::factory()->count(5)->featured()->create();
        Product::factory()->count(3)->outOfStock()->create();
    }
}