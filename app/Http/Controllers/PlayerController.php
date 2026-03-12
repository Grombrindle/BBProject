<?php

namespace App\Http\Controllers;

use App\Http\Resources\PlayerResource;
use App\Services\PlayerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class PlayerController extends Controller
{

    protected $playerService;

    public function __construct(PlayerService $playerService)
    {
        $this->playerService = $playerService;
    }

    public static function getRoutes()
    {
        Route::get('/players', [PlayerController::class, 'index']);
        Route::get('/players/{id}', [PlayerController::class, 'show']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/players', [PlayerController::class, 'store']);
            Route::put('/players/{id}', [PlayerController::class, 'update']);
            Route::delete('/players/{id}', [PlayerController::class, 'destroy']);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only(['team_id']);
        $perPage = $request->get('per_page', 15);
        $players = $this->playerService->list($filters, $perPage);
        return $this->paginatedResponse($players, PlayerResource::class);
    }

    public function show($id)
    {
        try {
            $player = $this->playerService->get($id);
            return $this->successResponse(new PlayerResource($player), 'Player retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'team_id' => 'required|exists:teams,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'position' => 'nullable|string|max:100',
            'number' => 'nullable|integer|min:0|max:99',
            'photo' => 'nullable|string|url',
        ]);

        try {
            $player = $this->playerService->create($validated);
            return $this->successResponse(new PlayerResource($player), 'Player created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'team_id' => 'sometimes|exists:teams,id',
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'position' => 'nullable|string|max:100',
            'number' => 'nullable|integer|min:0|max:99',
            'photo' => 'nullable|string|url',
        ]);

        try {
            $player = $this->playerService->update($id, $validated);
            return $this->successResponse(new PlayerResource($player), 'Player updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function destroy($id)
    {
        try {
            $this->playerService->delete($id);
            return $this->successResponse(null, 'Player deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}