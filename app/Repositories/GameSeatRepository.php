<?php

namespace App\Repositories;

use App\Models\GameSeat;
use Illuminate\Pagination\LengthAwarePaginator;

class GameSeatRepository
{
    public function find(int $id): ?GameSeat
    {
        return GameSeat::with(['game', 'seat.row'])->find($id);
    }

    public function create(array $data): GameSeat
    {
        return GameSeat::create($data);
    }

    public function update(int $id, array $data): GameSeat
    {
        $gameSeat = $this->find($id);
        if (!$gameSeat) {
            throw new \Exception("Game seat not found");
        }
        $gameSeat->update($data);
        return $gameSeat->fresh();
    }

    public function delete(int $id): bool
    {
        $gameSeat = $this->find($id);
        if (!$gameSeat) {
            throw new \Exception("Game seat not found");
        }
        return $gameSeat->delete();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = GameSeat::with(['game', 'seat']);
        if (isset($filters['game_id'])) {
            $query->where('game_id', $filters['game_id']);
        }
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        return $query->paginate($perPage);
    }

    public function initializeForGame($game)
    {
        $seats = $game->stadium->load('rows.seats')->rows->flatMap->seats;
        foreach ($seats as $seat) {
            $this->create([
                'game_id' => $game->id,
                'seat_id' => $seat->id,
                'status' => 'available',
            ]);
        }
    }
}