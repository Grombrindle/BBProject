<?php

namespace App\Http\Controllers;

use App\Http\Resources\BlockResource;
use App\Services\BlockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class BlockController extends Controller
{
    protected $blockService;

    public function __construct(BlockService $blockService)
    {
        $this->blockService = $blockService;
    }

    public static function getRoutes()
    {
        Route::get('/blocks', [BlockController::class, 'index']);
        Route::get('/blocks/{id}', [BlockController::class, 'show']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/blocks', [BlockController::class, 'store']);
            Route::put('/blocks/{id}', [BlockController::class, 'update']);
            Route::delete('/blocks/{id}', [BlockController::class, 'destroy']);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only(['stadium_id']);
        $perPage = $request->get('per_page', 15);
        $blocks = $this->blockService->list($filters, $perPage);
        return $this->paginatedResponse($blocks, BlockResource::class);
    }

    public function show($id)
    {
        try {
            $block = $this->blockService->get($id);
            return $this->successResponse(new BlockResource($block), 'Block retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'stadium_id' => 'required|exists:stadiums,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        try {
            $block = $this->blockService->create($validated);
            return $this->successResponse(new BlockResource($block), 'Block created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'stadium_id' => 'sometimes|exists:stadiums,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        try {
            $block = $this->blockService->update($id, $validated);
            return $this->successResponse(new BlockResource($block), 'Block updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function destroy($id)
    {
        try {
            $this->blockService->delete($id);
            return $this->successResponse(null, 'Block deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}