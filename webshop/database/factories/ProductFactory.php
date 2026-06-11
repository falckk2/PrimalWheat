<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<\App\Models\Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'slug' => Str::slug($name),
            'name_sv' => $name,
            'name_en' => $name,
            'description_sv' => fake()->paragraph(),
            'description_en' => fake()->paragraph(),
            'price_ore' => fake()->numberBetween(2000, 20000),
            'unit' => 'kg',
            'stock_quantity' => 50,
            'active' => true,
        ];
    }

    public function outOfStock(): static
    {
        return $this->state(['stock_quantity' => 0]);
    }
}
