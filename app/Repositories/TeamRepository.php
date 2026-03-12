<?php

namespace App\Repositories;

use App\Models\Team;
use Illuminate\Pagination\LengthAwarePaginator;

class TeamRepository
{
    public function find(int $id): ?Team
    {
        return Team::find($id);
    }

    public function create(array $data): Team
    {
        return Team::create($data);
    }

    public function update(int $id, array $data): Team
    {
        $team = $this->find($id);
        if (!$team) {
            throw new \Exception("Team not found");
        }
        $team->update($data);
        return $team->fresh();
    }

    public function delete(int $id): bool
    {
        $team = $this->find($id);
        if (!$team) {
            throw new \Exception("Team not found");
        }
        return $team->delete();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Team::query();
        // Add filters if needed
        return $query->paginate($perPage);
    }
}