<?php

namespace App\Repositories;

use App\Models\Block;
use Illuminate\Pagination\LengthAwarePaginator;

class BlockRepository
{
    public function find(int $id): ?Block
    {
        return Block::with('rows')->find($id);
    }

    public function create(array $data): Block
    {
        return Block::create($data);
    }

    public function update(int $id, array $data): Block
    {
        $block = $this->find($id);
        if (!$block) {
            throw new \Exception("Block not found");
        }
        $block->update($data);
        return $block->fresh();
    }

    public function delete(int $id): bool
    {
        $block = $this->find($id);
        if (!$block) {
            throw new \Exception("Block not found");
        }
        return $block->delete();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Block::with('stadium');
        if (isset($filters['stadium_id'])) {
            $query->where('stadium_id', $filters['stadium_id']);
        }
        return $query->paginate($perPage);
    }
}