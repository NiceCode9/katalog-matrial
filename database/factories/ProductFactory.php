<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'base_unit_id' => Unit::factory(),
            'sell_unit_id' => Unit::factory(),
            'sku' => fake()->unique()->bothify('SKU-####-????'),
            'name' => $name = fake()->words(3, true),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('####'),
            'base_price' => fake()->numberBetween(10000, 1000000),
            'is_active' => true,
        ];
    }
}
