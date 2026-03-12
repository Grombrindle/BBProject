<?php

namespace App\Repositories;

use App\Models\GamePrice;
use Illuminate\Pagination\LengthAwarePaginator;

class GamePriceRepository
{
    public function find(int $id): ?GamePrice
    {
        return GamePrice::with(['game', 'rowCategory'])->find($id);
    }

    public function create(array $data): GamePrice
    {
        return GamePrice::create($data);
    }

    public function update(int $id, array $data): GamePrice
    {
        $gamePrice = $this->find($id);
        if (!$gamePrice) {
            throw new \Exception("Game price not found");
        }
        $gamePrice->update($data);
        return $gamePrice->fresh();
    }

    public function delete(int $id): bool
    {
        $gamePrice = $this->find($id);
        if (!$gamePrice) {
            throw new \Exception("Game price not found");
        }
        return $gamePrice->delete();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = GamePrice::with(['game', 'rowCategory']);
        if (isset($filters['game_id'])) {
            $query->where('game_id', $filters['game_id']);
        }
        return $query->paginate($perPage);
    }
}