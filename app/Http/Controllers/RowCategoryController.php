<?php

namespace App\Http\Controllers;

use App\Http\Resources\RowCategoryResource;
use App\Services\RowCategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class RowCategoryController extends Controller
{
    protected $rowCategoryService;

    public function __construct(RowCategoryService $rowCategoryService)
    {
        $this->rowCategoryService = $rowCategoryService;
    }

    public static function getRoutes()
    {
        Route::get('/row-categories', [RowCategoryController::class, 'index']);
        Route::get('/row-categories/{id}', [RowCategoryController::class, 'show']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/row-categories', [RowCategoryController::class, 'store']);
            Route::put('/row-categories/{id}', [RowCategoryController::class, 'update']);
            Route::delete('/row-categories/{id}', [RowCategoryController::class, 'destroy']);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only(['stadium_id']);
        $perPage = $request->get('per_page', 15);
        $categories = $this->rowCategoryService->list($filters, $perPage);
        return $this->paginatedResponse($categories, RowCategoryResource::class);
    }

    public function show($id)
    {
        try {
            $category = $this->rowCategoryService->get($id);
            return $this->successResponse(new RowCategoryResource($category), 'Category retrieved successfully');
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
        ]);

        try {
            $category = $this->rowCategoryService->create($validated);
            return $this->successResponse(new RowCategoryResource($category), 'Category created successfully', 201);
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
        ]);

        try {
            $category = $this->rowCategoryService->update($id, $validated);
            return $this->successResponse(new RowCategoryResource($category), 'Category updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function destroy($id)
    {
        try {
            $this->rowCategoryService->delete($id);
            return $this->successResponse(null, 'Category deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}