<?php

namespace Database\Factories;

use App\Models\GameSeat;
use App\Models\Game;
use App\Models\Seat;
use Illuminate\Database\Eloquent\Factories\Factory;

class GameSeatFactory extends Factory
{
    protected $model = GameSeat::class;

    public function definition(): array
    {
        $statuses = ['available', 'reserved', 'sold', 'blocked'];
        return [
            'game_id' => Game::factory(),
            'seat_id' => Seat::factory(),
            'status' => fake()->randomElement($statuses),
        ];
    }
}