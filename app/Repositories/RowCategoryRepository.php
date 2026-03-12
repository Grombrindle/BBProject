<?php

namespace App\Repositories;

use App\Models\RowCategory;
use Illuminate\Pagination\LengthAwarePaginator;

class RowCategoryRepository
{
    /**
     * Find model by id.
     *
     * @param int $id
     * @return RowCategory|null
     */
    public function find(int $id): ?RowCategory
    {
        return RowCategory::find($id);
    }

    /**
     * Create a new model.
     *
     * @param array $data
     * @return RowCategory
     */
    public function create(array $data): RowCategory
    {
        return RowCategory::create($data);
    }

    /**
     * Update an existing model.
     *
     * @param int $id
     * @param array $data
     * @return RowCategory
     * @throws \Exception
     */
    public function update(int $id, array $data): RowCategory
    {
        $model = $this->find($id);
        if (!$model) {
            throw new \Exception("RowCategory not found");
        }
        $model->update($data);
        return $model->fresh();
    }

    /**
     * Delete a model.
     *
     * @param int $id
     * @return bool
     * @throws \Exception
     */
    public function delete(int $id): bool
    {
        $model = $this->find($id);
        if (!$model) {
            throw new \Exception("RowCategory not found");
        }
        return $model->delete();
    }

    /**
     * Paginate models with optional filters.
     *
     * @param int $perPage
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = RowCategory::query();

        // Apply filters dynamically (customize as needed)
        foreach ($filters as $field => $value) {
            if (in_array($field, (new RowCategory)->getFillable())) {
                $query->where($field, $value);
            }
        }

        return $query->paginate($perPage);
    }
}
