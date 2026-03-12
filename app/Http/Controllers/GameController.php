<?php

namespace App\Http\Controllers;

use App\Http\Resources\GameResource;
use App\Services\GameService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class GameController extends Controller
{

    protected $gameService;

    public function __construct(GameService $gameService)
    {
        $this->gameService = $gameService;
    }

    public static function getRoutes()
    {
        Route::get('/games', [GameController::class, 'index']);
        Route::get('/games/{id}', [GameController::class, 'show']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/games', [GameController::class, 'store']);
            Route::put('/games/{id}', [GameController::class, 'update']);
            Route::delete('/games/{id}', [GameController::class, 'destroy']);
            // Custom endpoints
            Route::post('/games/{id}/open-sales', [GameController::class, 'openSales']);
            Route::post('/games/{id}/close-sales', [GameController::class, 'closeSales']);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'from_date', 'to_date']);
        $perPage = $request->get('per_page', 15);
        $games = $this->gameService->list($filters, $perPage);
        return $this->paginatedResponse($games, GameResource::class);
    }

    public function show($id)
    {
        try {
            $game = $this->gameService->get($id);
            return $this->successResponse(new GameResource($game), 'Game retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'home_team_id' => 'required|exists:teams,id',
            'away_team_id' => 'required|exists:teams,id|different:home_team_id',
            'stadium_id' => 'required|exists:stadiums,id',
            'date_time' => 'required|date|after:now',
            'status' => 'sometimes|in:scheduled,ongoing,finished,cancelled',
            'ticket_sale_start' => 'nullable|date|before:ticket_sale_end',
            'ticket_sale_end' => 'nullable|date|after:ticket_sale_start',
            'notes' => 'nullable|string',
        ]);

        try {
            $game = $this->gameService->create($validated);
            return $this->successResponse(new GameResource($game), 'Game created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'home_team_id' => 'sometimes|exists:teams,id',
            'away_team_id' => 'sometimes|exists:teams,id|different:home_team_id',
            'stadium_id' => 'sometimes|exists:stadiums,id',
            'date_time' => 'sometimes|date|after:now',
            'status' => 'sometimes|in:scheduled,ongoing,finished,cancelled',
            'ticket_sale_start' => 'nullable|date|before:ticket_sale_end',
            'ticket_sale_end' => 'nullable|date|after:ticket_sale_start',
            'notes' => 'nullable|string',
        ]);

        try {
            $game = $this->gameService->update($id, $validated);
            return $this->successResponse(new GameResource($game), 'Game updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function destroy($id)
    {
        try {
            $this->gameService->delete($id);
            return $this->successResponse(null, 'Game deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function openSales(Request $request, $id)
    {
        $validated = $request->validate([
            'start' => 'required|date',
            'end' => 'required|date|after:start',
        ]);

        try {
            $this->gameService->openTicketSales($id, $validated['start'], $validated['end']);
            return $this->successResponse(null, 'Ticket sales opened');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function closeSales($id)
    {
        try {
            $this->gameService->closeTicketSales($id);
            return $this->successResponse(null, 'Ticket sales closed');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}