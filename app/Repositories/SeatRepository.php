<?php

namespace App\Repositories;

use App\Models\Seat;
use Illuminate\Pagination\LengthAwarePaginator;

class SeatRepository
{
    public function find(int $id): ?Seat
    {
        return Seat::with('row')->find($id);
    }

    public function create(array $data): Seat
    {
        return Seat::create($data);
    }

    public function update(int $id, array $data): Seat
    {
        $seat = $this->find($id);
        if (!$seat) {
            throw new \Exception("Seat not found");
        }
        $seat->update($data);
        return $seat->fresh();
    }

    public function delete(int $id): bool
    {
        $seat = $this->find($id);
        if (!$seat) {
            throw new \Exception("Seat not found");
        }
        return $seat->delete();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Seat::with('row');
        if (isset($filters['row_id'])) {
            $query->where('row_id', $filters['row_id']);
        }
        return $query->paginate($perPage);
    }
}