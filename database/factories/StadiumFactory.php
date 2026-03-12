<?php

namespace Database\Factories;

use App\Models\Stadium;
use Illuminate\Database\Eloquent\Factories\Factory;

class StadiumFactory extends Factory
{
    protected $model = Stadium::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company() . ' Arena',
            'city' => fake()->city(),
            'address' => fake()->address(),
            'total_capacity' => fake()->numberBetween(5000, 20000),
        ];
    }
}