<?php

namespace Database\Factories;

use App\Models\Block;
use App\Models\Stadium;
use Illuminate\Database\Eloquent\Factories\Factory;

class BlockFactory extends Factory
{
    protected $model = Block::class;

    public function definition(): array
    {
        return [
            'stadium_id' => Stadium::factory(),
            'name' => fake()->randomElement(['North', 'South', 'East', 'West']) . ' Stand',
            'description' => fake()->sentence(),
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}