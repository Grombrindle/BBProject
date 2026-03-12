<?php

namespace App\Services;

use App\Models\Block;
use App\Repositories\BlockRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class BlockService
{
    protected $repository;

    public function __construct(BlockRepository $repository)
    {
        $this->repository = $repository;
    }

    public function get(int $id): Block
    {
        $block = $this->repository->find($id);
        if (!$block) {
            throw new \Exception("Block not found");
        }
        return $block;
    }

    public function create(array $data): Block
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Block
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $block = $this->get($id);
        if ($block->rows()->exists()) {
            throw new \Exception("Cannot delete block with rows");
        }
        return $this->repository->delete($id);
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $filters);
    }
}