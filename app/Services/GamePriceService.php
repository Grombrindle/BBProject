<?php

namespace App\Services;

use App\Models\GamePrice;
use App\Repositories\GamePriceRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class GamePriceService
{
    protected $repository;

    public function __construct(GamePriceRepository $repository)
    {
        $this->repository = $repository;
    }

    public function get(int $id): GamePrice
    {
        $price = $this->repository->find($id);
        if (!$price) {
            throw new \Exception("Game price not found");
        }
        return $price;
    }

    public function create(array $data): GamePrice
    {
        // Ensure uniqueness
        if ($this->repository->findByGameAndCategory($data['game_id'], $data['row_category_id'])) {
            throw new \Exception("Price for this category already exists for this game");
        }
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): GamePrice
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