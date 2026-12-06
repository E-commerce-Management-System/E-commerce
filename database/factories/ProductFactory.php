<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $price = fake()->randomFloat(2, 5, 500);

        return [
            'category_id' => Category::inRandomOrder()->value('id') ?? Category::factory(),
            'brand_id'    => fake()->boolean(70) ? Brand::inRandomOrder()->value('id') : null,
            'sku'         => generate_sku(),
            'name'        => ucwords($name),
            'slug'        => Str::slug($name),
            'description' => fake()->paragraph(),
            'price'       => $price,
            'sale_price'  => fake()->boolean(30) ? round($price * 0.8, 2) : null,
            'stock'       => fake()->numberBetween(0, 200),
            'thumbnail'   => 'https://picsum.photos/seed/'.Str::slug($name).'/600/600',
            'featured'    => fake()->boolean(20),
            'status'      => true,
        ];
    }

    public function outOfStock(): static
    {
        return $this->state(fn () => ['stock' => 0]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['featured' => true]);
    }
}