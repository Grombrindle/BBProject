<?php

namespace Database\Factories;

use App\Models\Scan;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScanFactory extends Factory
{
    protected $model = Scan::class;

    public function definition(): array
    {
        $statuses = ['success', 'invalid', 'already_used'];
        return [
            'ticket_id' => Ticket::factory(),
            'scanned_at' => fake()->dateTimeBetween('-1 week', 'now'),
            'scanner_user_id' => User::factory(),
            'status' => fake()->randomElement($statuses),
        ];
    }
}