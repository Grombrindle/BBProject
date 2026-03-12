<?php

namespace Database\Factories;

use App\Models\GamePrice;
use App\Models\Game;
use App\Models\RowCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class GamePriceFactory extends Factory
{
    protected $model = GamePrice::class;

    public function definition(): array
    {
        return [
            'game_id' => Game::factory(),
            'row_category_id' => RowCategory::factory(),
            'price' => fake()->randomFloat(2, 10, 200),
        ];
    }
}