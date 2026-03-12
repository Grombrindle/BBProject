<?php

namespace App\Http\Controllers;

use App\Http\Resources\GamePriceResource;
use App\Services\GamePriceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class GamePriceController extends Controller
{

    protected $gamePriceService;

    public function __construct(GamePriceService $gamePriceService)
    {
        $this->gamePriceService = $gamePriceService;
    }

    public static function getRoutes()
    {
        Route::get('/game-prices', [GamePriceController::class, 'index']);
        Route::get('/game-prices/{id}', [GamePriceController::class, 'show']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/game-prices', [GamePriceController::class, 'store']);
            Route::put('/game-prices/{id}', [GamePriceController::class, 'update']);
            Route::delete('/game-prices/{id}', [GamePriceController::class, 'destroy']);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only(['game_id']);
        $perPage = $request->get('per_page', 15);
        $prices = $this->gamePriceService->list($filters, $perPage);
        return $this->paginatedResponse($prices, GamePriceResource::class);
    }

    public function show($id)
    {
        try {
            $price = $this->gamePriceService->get($id);
            return $this->successResponse(new GamePriceResource($price), 'Game price retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_id' => 'required|exists:games,id',
            'row_category_id' => 'required|exists:row_categories,id',
            'price' => 'required|numeric|min:0',
        ]);

        try {
            $price = $this->gamePriceService->create($validated);
            return $this->successResponse(new GamePriceResource($price), 'Game price created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'game_id' => 'sometimes|exists:games,id',
            'row_category_id' => 'sometimes|exists:row_categories,id',
            'price' => 'sometimes|numeric|min:0',
        ]);

        try {
            $price = $this->gamePriceService->update($id, $validated);
            return $this->successResponse(new GamePriceResource($price), 'Game price updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function destroy($id)
    {
        try {
            $this->gamePriceService->delete($id);
            return $this->successResponse(null, 'Game price deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}