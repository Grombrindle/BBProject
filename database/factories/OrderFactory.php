<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $statuses = ['pending', 'paid', 'cancelled', 'refunded'];
        return [
            'user_id' => User::factory(),
            'order_number' => 'ORD-' . strtoupper(fake()->unique()->lexify('??????')),
            'total_amount' => fake()->randomFloat(2, 20, 500),
            'status' => fake()->randomElement($statuses),
            'payment_method' => fake()->randomElement(['credit_card', 'paypal', 'cash']),
            'payment_details' => json_encode(['transaction_id' => fake()->uuid()]),
            'ordered_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}