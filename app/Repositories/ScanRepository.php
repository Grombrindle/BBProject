<?php

namespace App\Repositories;

use App\Models\Scan;
use Illuminate\Pagination\LengthAwarePaginator;

class ScanRepository
{
    public function find(int $id): ?Scan
    {
        return Scan::with(['ticket', 'scanner'])->find($id);
    }

    public function create(array $data): Scan
    {
        return Scan::create($data);
    }

    public function update(int $id, array $data): Scan
    {
        $scan = $this->find($id);
        if (!$scan) {
            throw new \Exception("Scan not found");
        }
        $scan->update($data);
        return $scan->fresh();
    }

    public function delete(int $id): bool
    {
        $scan = $this->find($id);
        if (!$scan) {
            throw new \Exception("Scan not found");
        }
        return $scan->delete();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Scan::with(['ticket', 'scanner']);
        if (isset($filters['ticket_id'])) {
            $query->where('ticket_id', $filters['ticket_id']);
        }
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        return $query->paginate($perPage);
    }
}