<?php

namespace App\Http\Controllers;

use App\Http\Resources\TeamResource;
use App\Services\TeamService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class TeamController extends Controller
{

    protected $teamService;

    public function __construct(TeamService $teamService)
    {
        $this->teamService = $teamService;
    }

    public static function getRoutes()
    {
        Route::get('/teams', [TeamController::class, 'index']);
        Route::get('/teams/{id}', [TeamController::class, 'show']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/teams', [TeamController::class, 'store']);
            Route::put('/teams/{id}', [TeamController::class, 'update']);
            Route::delete('/teams/{id}', [TeamController::class, 'destroy']);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only([]);
        $perPage = $request->get('per_page', 15);
        $teams = $this->teamService->list($filters, $perPage);
        return $this->paginatedResponse($teams, TeamResource::class);
    }

    public function show($id)
    {
        try {
            $team = $this->teamService->get($id);
            return $this->successResponse(new TeamResource($team), 'Team retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|string|url',
            'founded_year' => 'nullable|integer|min:1800|max:' . date('Y'),
        ]);

        try {
            $team = $this->teamService->create($validated);
            return $this->successResponse(new TeamResource($team), 'Team created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'logo' => 'nullable|string|url',
            'founded_year' => 'nullable|integer|min:1800|max:' . date('Y'),
        ]);

        try {
            $team = $this->teamService->update($id, $validated);
            return $this->successResponse(new TeamResource($team), 'Team updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function destroy($id)
    {
        try {
            $this->teamService->delete($id);
            return $this->successResponse(null, 'Team deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}