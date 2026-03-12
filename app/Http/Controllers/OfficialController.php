<?php

namespace App\Http\Controllers;

use App\Http\Resources\OfficialResource;
use App\Services\OfficialService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class OfficialController extends Controller
{

    protected $officialService;

    public function __construct(OfficialService $officialService)
    {
        $this->officialService = $officialService;
    }

    public static function getRoutes()
    {
        Route::get('/officials', [OfficialController::class, 'index']);
        Route::get('/officials/{id}', [OfficialController::class, 'show']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/officials', [OfficialController::class, 'store']);
            Route::put('/officials/{id}', [OfficialController::class, 'update']);
            Route::delete('/officials/{id}', [OfficialController::class, 'destroy']);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only(['role']);
        $perPage = $request->get('per_page', 15);
        $officials = $this->officialService->list($filters, $perPage);
        return $this->paginatedResponse($officials, OfficialResource::class);
    }

    public function show($id)
    {
        try {
            $official = $this->officialService->get($id);
            return $this->successResponse(new OfficialResource($official), 'Official retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|string|url',
            'role' => 'required|string|in:referee,analyst,commentator',
        ]);

        try {
            $official = $this->officialService->create($validated);
            return $this->successResponse(new OfficialResource($official), 'Official created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'image' => 'nullable|string|url',
            'role' => 'sometimes|string|in:referee,analyst,commentator',
        ]);

        try {
            $official = $this->officialService->update($id, $validated);
            return $this->successResponse(new OfficialResource($official), 'Official updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function destroy($id)
    {
        try {
            $this->officialService->delete($id);
            return $this->successResponse(null, 'Official deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}