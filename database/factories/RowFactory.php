<?php

namespace Database\Factories;

use App\Models\Row;
use App\Models\Stadium;
use App\Models\Block;
use App\Models\RowCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class RowFactory extends Factory
{
    protected $model = Row::class;

    public function definition(): array
    {
        return [
            'stadium_id' => Stadium::factory(),
            'block_id' => Block::factory(),
            'row_category_id' => RowCategory::factory(),
            'name' => fake()->randomLetter(),
            'capacity' => fake()->numberBetween(20, 100),
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }
}