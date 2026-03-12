<?php

namespace App\Services;

use App\Models\Stadium;
use App\Repositories\StadiumRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class StadiumService
{
    protected $repository;

    public function __construct(StadiumRepository $repository)
    {
        $this->repository = $repository;
    }

    public function get(int $id): Stadium
    {
        $stadium = $this->repository->find($id);
        if (!$stadium) {
            throw new \Exception("Stadium not found");
        }
        return $stadium;
    }

    public function create(array $data): Stadium
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Stadium
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $stadium = $this->get($id);
        // Prevent deletion if games exist
        if ($stadium->games()->exists()) {
            throw new \Exception("Cannot delete stadium with scheduled games");
        }
        return $this->repository->delete($id);
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $filters);
    }
}