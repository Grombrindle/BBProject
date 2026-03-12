<?php

namespace App\Services;

use App\Models\Player;
use App\Repositories\PlayerRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class PlayerService
{
    protected $repository;

    public function __construct(PlayerRepository $repository)
    {
        $this->repository = $repository;
    }

    public function get(int $id): Player
    {
        $player = $this->repository->find($id);
        if (!$player) {
            throw new \Exception("Player not found");
        }
        return $player;
    }

    public function create(array $data): Player
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Player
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