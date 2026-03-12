<?php

namespace App\Services;

use App\Models\Game;
use App\Repositories\GameRepository;
use App\Repositories\GameSeatRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class GameService
{
    protected $gameRepository;
    protected $gameSeatRepository;

    public function __construct(GameRepository $gameRepository, GameSeatRepository $gameSeatRepository)
    {
        $this->gameRepository = $gameRepository;
        $this->gameSeatRepository = $gameSeatRepository;
    }

    public function get(int $id): Game
    {
        $game = $this->gameRepository->find($id);
        if (!$game) {
            throw new \Exception("Game not found");
        }
        return $game;
    }

    public function create(array $data): Game
    {
        // Validate business rules
        if ($data['home_team_id'] == $data['away_team_id']) {
            throw new \InvalidArgumentException("Home and away teams must be different");
        }

        $game = $this->gameRepository->create($data);

        // Initialize game_seats for all seats in the stadium
        $this->gameSeatRepository->initializeForGame($game);

        return $game;
    }

    public function update(int $id, array $data): Game
    {
        return $this->gameRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $game = $this->get($id);
        // Prevent deletion if tickets are sold
        if ($game->tickets()->exists()) {
            throw new \Exception("Cannot delete game with sold tickets");
        }
        return $this->gameRepository->delete($id);
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->gameRepository->paginate($perPage, $filters);
    }
}