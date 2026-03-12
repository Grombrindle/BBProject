<?php

namespace App\Services;

use App\Models\Row;
use App\Repositories\RowRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class RowService
{
    protected $repository;

    public function __construct(RowRepository $repository)
    {
        $this->repository = $repository;
    }

    public function get(int $id): Row
    {
        $row = $this->repository->find($id);
        if (!$row) {
            throw new \Exception("Row not found");
        }
        return $row;
    }

    public function create(array $data): Row
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Row
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $row = $this->get($id);
        if ($row->seats()->exists()) {
            throw new \Exception("Cannot delete row with seats");
        }
        return $this->repository->delete($id);
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $filters);
    }
}