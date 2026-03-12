<?php

namespace App\Http\Controllers;

use App\Http\Resources\GameSeatResource;
use App\Services\GameSeatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class GameSeatController extends Controller
{
    protected $gameSeatService;

    public function __construct(GameSeatService $gameSeatService)
    {
        $this->gameSeatService = $gameSeatService;
    }

    public static function getRoutes()
    {
        Route::get('/game-seats', [GameSeatController::class, 'index']);
        Route::get('/game-seats/{id}', [GameSeatController::class, 'show']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/game-seats/{id}/reserve', [GameSeatController::class, 'reserve']);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only(['game_id', 'status']);
        $perPage = $request->get('per_page', 15);
        $gameSeats = $this->gameSeatService->list($filters, $perPage);
        return $this->paginatedResponse($gameSeats, GameSeatResource::class);
    }

    public function show($id)
    {
        try {
            $gameSeat = $this->gameSeatService->get($id);
            return $this->successResponse(new GameSeatResource($gameSeat), 'Game seat retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    public function reserve(Request $request, $id)
    {
        try {
            $gameSeat = $this->gameSeatService->reserveSeat($id, null);
            return $this->successResponse(new GameSeatResource($gameSeat), 'Seat reserved');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}