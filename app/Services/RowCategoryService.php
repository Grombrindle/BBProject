<?php

namespace App\Services;

use App\Models\RowCategory;
use App\Repositories\RowCategoryRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class RowCategoryService
{
    protected $repository;

    public function __construct(RowCategoryRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get a model by ID.
     *
     * @param int $id
     * @return RowCategory
     * @throws \Exception
     */
    public function get(int $id): RowCategory
    {
        $model = $this->repository->find($id);
        if (!$model) {
            throw new \Exception("RowCategory not found");
        }
        return $model;
    }

    /**
     * Create a new model.
     *
     * @param array $data
     * @return RowCategory
     */
    public function create(array $data): RowCategory
    {
        // Add business logic/validation here
        return $this->repository->create($data);
    }

    /**
     * Update a model.
     *
     * @param int $id
     * @param array $data
     * @return RowCategory
     */
    public function update(int $id, array $data): RowCategory
    {
        // You could add logic here (e.g., check permissions)
        return $this->repository->update($id, $data);
    }

    /**
     * Delete a model.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        // You could add logic (e.g., prevent deletion if has related records)
        return $this->repository->delete($id);
    }

    /**
     * List models with pagination and filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $filters);
    }
}
