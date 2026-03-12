<?php

namespace App\Services;

use App\Models\Seat;
use App\Repositories\SeatRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class SeatService
{
    protected $repository;

    public function __construct(SeatRepository $repository)
    {
        $this->repository = $repository;
    }

    public function get(int $id): Seat
    {
        $seat = $this->repository->find($id);
        if (!$seat) {
            throw new \Exception("Seat not found");
        }
        return $seat;
    }

    public function create(array $data): Seat
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Seat
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $filters);
    }
}