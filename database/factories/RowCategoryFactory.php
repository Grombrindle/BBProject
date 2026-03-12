<?php

namespace Database\Factories;

use App\Models\RowCategory;
use App\Models\Stadium;
use Illuminate\Database\Eloquent\Factories\Factory;

class RowCategoryFactory extends Factory
{
    protected $model = RowCategory::class;

    public function definition(): array
    {
        return [
            'stadium_id' => Stadium::factory(),
            'name' => fake()->randomElement(['VIP', 'Category 1', 'Category 2', 'Family', 'Students']),
            'description' => fake()->sentence(),
        ];
    }
}