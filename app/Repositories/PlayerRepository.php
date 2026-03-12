<?php

namespace App\Repositories;

use App\Models\Player;
use Illuminate\Pagination\LengthAwarePaginator;

class PlayerRepository
{
    public function find(int $id): ?Player
    {
        return Player::find($id);
    }

    public function create(array $data): Player
    {
        return Player::create($data);
    }

    public function update(int $id, array $data): Player
    {
        $player = $this->find($id);
        if (!$player) {
            throw new \Exception("Player not found");
        }
        $player->update($data);
        return $player->fresh();
    }

    public function delete(int $id): bool
    {
        $player = $this->find($id);
        if (!$player) {
            throw new \Exception("Player not found");
        }
        return $player->delete();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Player::with('team');
        if (isset($filters['team_id'])) {
            $query->where('team_id', $filters['team_id']);
        }
        return $query->paginate($perPage);
    }
}