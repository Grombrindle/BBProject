<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\Game;
use App\Models\GameOfficial;
use App\Models\GamePrice;
use App\Models\GameSeat;
use App\Models\Official;
use App\Models\Order;
use App\Models\Player;
use App\Models\Row;
use App\Models\RowCategory;
use App\Models\Seat;
use App\Models\Stadium;
use App\Models\Team;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Scan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'name' => 'Admin User',
        ]);

        // Create 10 regular users
        $users = User::factory(10)->create();

        // Create 8 teams, each with 12 players
        $teams = Team::factory(8)->create();
        foreach ($teams as $team) {
            Player::factory(12)->create(['team_id' => $team->id]);
        }

        // Create 3 stadiums with structure
        $stadiums = Stadium::factory(3)->create();
        foreach ($stadiums as $stadium) {
            // Create 2-4 row categories per stadium
            $categories = RowCategory::factory(rand(2, 4))->create(['stadium_id' => $stadium->id]);

            // Create 2-4 blocks per stadium
            $blocks = Block::factory(rand(2, 4))->create(['stadium_id' => $stadium->id]);

            // For each block, create 5-15 rows
            foreach ($blocks as $block) {
                $numRows = rand(5, 15);
                for ($i = 1; $i <= $numRows; $i++) {
                    $row = Row::factory()->create([
                        'stadium_id' => $stadium->id,
                        'block_id' => $block->id,
                        'row_category_id' => $categories->random()->id,
                        'name' => $block->name[0] . '-' . $i,
                        'capacity' => rand(20, 50),
                        'sort_order' => $i,
                    ]);
                    // Create seats for this row
                    for ($s = 1; $s <= $row->capacity; $s++) {
                        Seat::factory()->create([
                            'row_id' => $row->id,
                            'seat_number' => (string) $s,
                        ]);
                    }
                }
            }
        }

        // Create 15 officials (5 of each role)
        Official::factory(5)->create(['role' => 'referee']);
        Official::factory(5)->create(['role' => 'analyst']);
        Official::factory(5)->create(['role' => 'commentator']);

        // Create 20 games over next 3 months
        $games = Game::factory(20)->create();

        // Assign officials to games (each game gets 2-4 officials with roles)
        $officials = Official::all();
        foreach ($games as $game) {
            $numOfficials = rand(2, 4);
            $selected = $officials->random($numOfficials);
            foreach ($selected as $official) {
                GameOfficial::create([
                    'game_id' => $game->id,
                    'official_id' => $official->id,
                    'role' => $official->role, // can be overridden, but keep same for simplicity
                ]);
            }
        }

        // Create game prices for each game based on its stadium's row categories
        foreach ($games as $game) {
            $stadium = $game->stadium;
            $categories = $stadium->rowCategories;
            foreach ($categories as $category) {
                GamePrice::factory()->create([
                    'game_id' => $game->id,
                    'row_category_id' => $category->id,
                    'price' => rand(10, 200) + ($category->name === 'VIP' ? 100 : 0),
                ]);
            }
        }

        // Generate game_seats for each game (all seats in the stadium)
        foreach ($games as $game) {
            $stadium = $game->stadium;
            $seats = Seat::whereHas('row', function ($q) use ($stadium) {
                $q->where('stadium_id', $stadium->id);
            })->get();

            foreach ($seats as $seat) {
                GameSeat::create([
                    'game_id' => $game->id,
                    'seat_id' => $seat->id,
                    'status' => 'available',
                ]);
            }
        }

        // Create some orders and tickets for games that are in the past (or upcoming with sales open)
        $gamesWithSales = Game::where('ticket_sale_start', '<=', now())
            ->where('ticket_sale_end', '>=', now())
            ->orWhere('date_time', '<', now()) // past games might have had tickets
            ->get();

        foreach ($gamesWithSales->random(min(5, $gamesWithSales->count())) as $game) {
            // Create 1-3 orders per game
            $numOrders = rand(1, 3);
            for ($i = 0; $i < $numOrders; $i++) {
                $user = $users->random();
                $order = Order::factory()->create([
                    'user_id' => $user->id,
                    'status' => 'paid',
                    'ordered_at' => fake()->dateTimeBetween('-2 weeks', 'now'),
                ]);

                // Pick 1-5 available game_seats for this game
                $availableSeats = GameSeat::where('game_id', $game->id)
                    ->where('status', 'available')
                    ->inRandomOrder()
                    ->limit(rand(1, 5))
                    ->get();

                foreach ($availableSeats as $gameSeat) {
                    // Get price based on row category
                    $rowCategoryId = $gameSeat->seat->row->row_category_id;
                    $price = GamePrice::where('game_id', $game->id)
                        ->where('row_category_id', $rowCategoryId)
                        ->value('price') ?? rand(20, 100);

                    Ticket::factory()->create([
                        'game_seat_id' => $gameSeat->id,
                        'order_id' => $order->id,
                        'user_id' => $user->id,
                        'price_paid' => $price,
                        'status' => 'active',
                        'used_at' => null,
                    ]);

                    // Mark game seat as sold
                    $gameSeat->status = 'sold';
                    $gameSeat->save();
                }

                // Update order total
                $order->total_amount = $order->tickets->sum('price_paid');
                $order->save();
            }
        }

        // Create some scans for tickets that are for past games
        $pastGames = Game::where('date_time', '<', now())->get();
        foreach ($pastGames as $game) {
            $tickets = Ticket::whereHas('gameSeat', function ($q) use ($game) {
                $q->where('game_id', $game->id);
            })->where('status', 'active')->get();

            foreach ($tickets->random(min(3, $tickets->count())) as $ticket) {
                Scan::factory()->create([
                    'ticket_id' => $ticket->id,
                    'scanner_user_id' => User::where('role', 'admin')->first()->id,
                    'status' => 'success',
                    'scanned_at' => fake()->dateTimeBetween($game->date_time, $game->date_time->addHours(3)),
                ]);
                $ticket->status = 'used';
                $ticket->used_at = now();
                $ticket->save();
            }
        }
    }
}