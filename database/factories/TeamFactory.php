<?php

namespace Database\Factories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeamFactory extends Factory
{
    protected $model = Team::class;

    public function definition(): array
    {
        return [
            'name' => fake()->city() . ' ' . fake()->randomElement(['Eagles', 'Tigers', 'Lions', 'Sharks', 'Wolves']),
            'logo' => fake()->imageUrl(200, 200, 'sports', true, 'team'),
            'founded_year' => fake()->numberBetween(1950, 2020),
        ];
    }
}