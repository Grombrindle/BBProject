<?php

namespace App\Http\Controllers;

use App\Http\Resources\RowResource;
use App\Services\RowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class RowController extends Controller
{
    protected $rowService;

    public function __construct(RowService $rowService)
    {
        $this->rowService = $rowService;
    }

    public static function getRoutes()
    {
        Route::get('/rows', [RowController::class, 'index']);
        Route::get('/rows/{id}', [RowController::class, 'show']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/rows', [RowController::class, 'store']);
            Route::put('/rows/{id}', [RowController::class, 'update']);
            Route::delete('/rows/{id}', [RowController::class, 'destroy']);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only(['stadium_id', 'block_id']);
        $perPage = $request->get('per_page', 15);
        $rows = $this->rowService->list($filters, $perPage);
        return $this->paginatedResponse($rows, RowResource::class);
    }

    public function show($id)
    {
        try {
            $row = $this->rowService->get($id);
            return $this->successResponse(new RowResource($row), 'Row retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'stadium_id' => 'required|exists:stadiums,id',
            'block_id' => 'nullable|exists:blocks,id',
            'row_category_id' => 'nullable|exists:row_categories,id',
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'sort_order' => 'nullable|integer',
        ]);

        try {
            $row = $this->rowService->create($validated);
            return $this->successResponse(new RowResource($row), 'Row created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'stadium_id' => 'sometimes|exists:stadiums,id',
            'block_id' => 'nullable|exists:blocks,id',
            'row_category_id' => 'nullable|exists:row_categories,id',
            'name' => 'sometimes|string|max:255',
            'capacity' => 'sometimes|integer|min:1',
            'sort_order' => 'nullable|integer',
        ]);

        try {
            $row = $this->rowService->update($id, $validated);
            return $this->successResponse(new RowResource($row), 'Row updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function destroy($id)
    {
        try {
            $this->rowService->delete($id);
            return $this->successResponse(null, 'Row deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}