<?php

namespace App\Services;

use App\Models\GameSeat;
use App\Repositories\GameSeatRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class GameSeatService
{
    protected $repository;

    public function __construct(GameSeatRepository $repository)
    {
        $this->repository = $repository;
    }

    public function get(int $id): GameSeat
    {
        $gameSeat = $this->repository->find($id);
        if (!$gameSeat) {
            throw new \Exception("Game seat not found");
        }
        return $gameSeat;
    }

    public function create(array $data): GameSeat
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): GameSeat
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

    public function reserveSeat($gameSeatId, $orderId)
    {
        $gameSeat = $this->get($gameSeatId);
        if ($gameSeat->status !== 'available') {
            throw new \Exception("Seat is not available");
        }
        $gameSeat->status = 'reserved';
        $gameSeat->save();
        return $gameSeat;
    }

    public function markSold($gameSeatId)
    {
        $gameSeat = $this->get($gameSeatId);
        $gameSeat->status = 'sold';
        $gameSeat->save();
        return $gameSeat;
    }
}