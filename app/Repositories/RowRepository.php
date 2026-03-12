<?php

namespace App\Repositories;

use App\Models\Row;
use Illuminate\Pagination\LengthAwarePaginator;

class RowRepository
{
    public function find(int $id): ?Row
    {
        return Row::with(['stadium', 'block', 'category', 'seats'])->find($id);
    }

    public function create(array $data): Row
    {
        return Row::create($data);
    }

    public function update(int $id, array $data): Row
    {
        $row = $this->find($id);
        if (!$row) {
            throw new \Exception("Row not found");
        }
        $row->update($data);
        return $row->fresh();
    }

    public function delete(int $id): bool
    {
        $row = $this->find($id);
        if (!$row) {
            throw new \Exception("Row not found");
        }
        return $row->delete();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Row::with(['stadium', 'block', 'category']);
        if (isset($filters['stadium_id'])) {
            $query->where('stadium_id', $filters['stadium_id']);
        }
        if (isset($filters['block_id'])) {
            $query->where('block_id', $filters['block_id']);
        }
        return $query->paginate($perPage);
    }
}