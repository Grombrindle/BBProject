<?php

namespace App\Repositories;

use App\Models\Game;
use Illuminate\Pagination\LengthAwarePaginator;

class GameRepository
{
    public function find(int $id): ?Game
    {
        return Game::find($id);
    }

    public function create(array $data): Game
    {
        return Game::create($data);
    }

    public function update(int $id, array $data): Game
    {
        $game = $this->find($id);
        if (!$game) {
            throw new \Exception("Game not found");
        }
        $game->update($data);
        return $game->fresh();
    }

    public function delete(int $id): bool
    {
        $game = $this->find($id);
        if (!$game) {
            throw new \Exception("Game not found");
        }
        return $game->delete();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Game::with(['homeTeam', 'awayTeam', 'stadium']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (isset($filters['from_date'])) {
            $query->where('date_time', '>=', $filters['from_date']);
        }
        if (isset($filters['to_date'])) {
            $query->where('date_time', '<=', $filters['to_date']);
        }

        return $query->paginate($perPage);
    }
}