<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\GameSeat;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        $statuses = ['active', 'used', 'refunded'];
        return [
            'game_seat_id' => GameSeat::factory(),
            'order_id' => Order::factory(),
            'user_id' => User::factory(),
            'ticket_code' => 'TCK-' . strtoupper(fake()->unique()->lexify('????????')),
            'qr_code' => 'QR-' . strtoupper(fake()->unique()->lexify('????????????')),
            'price_paid' => fake()->randomFloat(2, 10, 200),
            'status' => fake()->randomElement($statuses),
            'used_at' => fake()->optional(0.3)->dateTimeBetween('-1 week', 'now'),
        ];
    }
}