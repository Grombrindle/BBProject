<?php

namespace App\Services;

use App\Models\Team;
use App\Repositories\TeamRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class TeamService
{
    protected $repository;

    public function __construct(TeamRepository $repository)
    {
        $this->repository = $repository;
    }

    public function get(int $id): Team
    {
        $team = $this->repository->find($id);
        if (!$team) {
            throw new \Exception("Team not found");
        }
        return $team;
    }

    public function create(array $data): Team
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Team
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $team = $this->get($id);
        // Prevent deletion if team has games or players
        if ($team->players()->exists() || $team->homeGames()->exists() || $team->awayGames()->exists()) {
            throw new \Exception("Cannot delete team with associated players or games");
        }
        return $this->repository->delete($id);
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $filters);
    }
}