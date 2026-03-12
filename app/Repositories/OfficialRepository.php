<?php

namespace App\Repositories;

use App\Models\Official;
use Illuminate\Pagination\LengthAwarePaginator;

class OfficialRepository
{
    public function find(int $id): ?Official
    {
        return Official::find($id);
    }

    public function create(array $data): Official
    {
        return Official::create($data);
    }

    public function update(int $id, array $data): Official
    {
        $official = $this->find($id);
        if (!$official) {
            throw new \Exception("Official not found");
        }
        $official->update($data);
        return $official->fresh();
    }

    public function delete(int $id): bool
    {
        $official = $this->find($id);
        if (!$official) {
            throw new \Exception("Official not found");
        }
        return $official->delete();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Official::query();
        if (isset($filters['role'])) {
            $query->where('role', $filters['role']);
        }
        return $query->paginate($perPage);
    }
}