<?php

namespace App\Services;

use App\Models\Official;
use App\Repositories\OfficialRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class OfficialService
{
    protected $repository;

    public function __construct(OfficialRepository $repository)
    {
        $this->repository = $repository;
    }

    public function get(int $id): Official
    {
        $official = $this->repository->find($id);
        if (!$official) {
            throw new \Exception("Official not found");
        }
        return $official;
    }

    public function create(array $data): Official
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Official
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $official = $this->get($id);
        // Detach from games first
        $official->games()->detach();
        return $this->repository->delete($id);
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $filters);
    }
}