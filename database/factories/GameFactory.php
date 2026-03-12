<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\Team;
use App\Models\Stadium;
use Illuminate\Database\Eloquent\Factories\Factory;

class GameFactory extends Factory
{
    protected $model = Game::class;

    public function definition(): array
    {
        $statuses = ['scheduled', 'ongoing', 'finished', 'cancelled'];
        return [
            'home_team_id' => Team::factory(),
            'away_team_id' => Team::factory(),
            'stadium_id' => Stadium::factory(),
            'date_time' => fake()->dateTimeBetween('+1 week', '+3 months'),
            'status' => fake()->randomElement($statuses),
            'ticket_sale_start' => fake()->dateTimeBetween('-1 week', 'now'),
            'ticket_sale_end' => fake()->dateTimeBetween('+1 week', '+2 weeks'),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}