<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<\App\Models\Category> */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'slug' => Str::slug($name),
            'name_sv' => $name,
            'name_en' => $name,
            'section' => 'grains',
            'sort' => 0,
        ];
    }

    public function tools(): static
    {
        return $this->state(['section' => 'tools']);
    }
}
