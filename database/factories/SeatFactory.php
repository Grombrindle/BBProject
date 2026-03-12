<?php

namespace Database\Factories;

use App\Models\Seat;
use App\Models\Row;
use Illuminate\Database\Eloquent\Factories\Factory;

class SeatFactory extends Factory
{
    protected $model = Seat::class;

    public function definition(): array
    {
        return [
            'row_id' => Row::factory(),
            'seat_number' => (string) fake()->numberBetween(1, 50),
        ];
    }
}