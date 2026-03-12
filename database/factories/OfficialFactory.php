<?php

namespace Database\Factories;

use App\Models\Official;
use Illuminate\Database\Eloquent\Factories\Factory;

class OfficialFactory extends Factory
{
    protected $model = Official::class;

    public function definition(): array
    {
        $roles = ['referee', 'analyst', 'commentator'];
        return [
            'name' => fake()->name(),
            'image' => fake()->imageUrl(200, 200, 'people'),
            'role' => fake()->randomElement($roles),
        ];
    }
}