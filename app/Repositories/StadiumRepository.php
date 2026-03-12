<?php

namespace App\Repositories;

use App\Models\Stadium;
use Illuminate\Pagination\LengthAwarePaginator;

class StadiumRepository
{
    public function find(int $id): ?Stadium
    {
        return Stadium::with(['blocks.rows', 'rowCategories'])->find($id);
    }

    public function create(array $data): Stadium
    {
        return Stadium::create($data);
    }

    public function update(int $id, array $data): Stadium
    {
        $stadium = $this->find($id);
        if (!$stadium) {
            throw new \Exception("Stadium not found");
        }
        $stadium->update($data);
        return $stadium->fresh();
    }

    public function delete(int $id): bool
    {
        $stadium = $this->find($id);
        if (!$stadium) {
            throw new \Exception("Stadium not found");
        }
        return $stadium->delete();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Stadium::query();
        if (isset($filters['city'])) {
            $query->where('city', 'like', '%' . $filters['city'] . '%');
        }
        return $query->paginate($perPage);
    }
}