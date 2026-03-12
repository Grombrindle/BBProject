<?php

namespace App\Http\Controllers;

use App\Http\Resources\StadiumResource;
use App\Services\StadiumService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class StadiumController extends Controller
{

    protected $stadiumService;

    public function __construct(StadiumService $stadiumService)
    {
        $this->stadiumService = $stadiumService;
    }

    public static function getRoutes()
    {
        Route::get('/stadiums', [StadiumController::class, 'index']);
        Route::get('/stadiums/{id}', [StadiumController::class, 'show']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/stadiums', [StadiumController::class, 'store']);
            Route::put('/stadiums/{id}', [StadiumController::class, 'update']);
            Route::delete('/stadiums/{id}', [StadiumController::class, 'destroy']);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only(['city']);
        $perPage = $request->get('per_page', 15);
        $stadiums = $this->stadiumService->list($filters, $perPage);
        return $this->paginatedResponse($stadiums, StadiumResource::class);
    }

    public function show($id)
    {
        try {
            $stadium = $this->stadiumService->get($id);
            return $this->successResponse(new StadiumResource($stadium), 'Stadium retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'nullable|string',
            'total_capacity' => 'nullable|integer|min:0',
        ]);

        try {
            $stadium = $this->stadiumService->create($validated);
            return $this->successResponse(new StadiumResource($stadium), 'Stadium created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'city' => 'sometimes|string|max:255',
            'address' => 'nullable|string',
            'total_capacity' => 'nullable|integer|min:0',
        ]);

        try {
            $stadium = $this->stadiumService->update($id, $validated);
            return $this->successResponse(new StadiumResource($stadium), 'Stadium updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function destroy($id)
    {
        try {
            $this->stadiumService->delete($id);
            return $this->successResponse(null, 'Stadium deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}