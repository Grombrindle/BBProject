<?php

namespace Database\Factories;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlayerFactory extends Factory
{
    protected $model = Player::class;

    public function definition(): array
    {
        $positions = ['Point Guard', 'Shooting Guard', 'Small Forward', 'Power Forward', 'Center'];
        return [
            'team_id' => Team::factory(),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'position' => fake()->randomElement($positions),
            'number' => fake()->numberBetween(0, 99),
            'photo' => fake()->imageUrl(300, 300, 'person'),
        ];
    }
}