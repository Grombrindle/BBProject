<?php

namespace App\Http\Controllers;

use App\Http\Resources\SeatResource;
use App\Services\SeatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class SeatController extends Controller
{
    protected $seatService;

    public function __construct(SeatService $seatService)
    {
        $this->seatService = $seatService;
    }

    public static function getRoutes()
    {
        Route::get('/seats', [SeatController::class, 'index']);
        Route::get('/seats/{id}', [SeatController::class, 'show']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/seats', [SeatController::class, 'store']);
            Route::put('/seats/{id}', [SeatController::class, 'update']);
            Route::delete('/seats/{id}', [SeatController::class, 'destroy']);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only(['row_id']);
        $perPage = $request->get('per_page', 15);
        $seats = $this->seatService->list($filters, $perPage);
        return $this->paginatedResponse($seats, SeatResource::class);
    }

    public function show($id)
    {
        try {
            $seat = $this->seatService->get($id);
            return $this->successResponse(new SeatResource($seat), 'Seat retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'row_id' => 'required|exists:rows,id',
            'seat_number' => 'required|string|max:50',
        ]);

        try {
            $seat = $this->seatService->create($validated);
            return $this->successResponse(new SeatResource($seat), 'Seat created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'row_id' => 'sometimes|exists:rows,id',
            'seat_number' => 'sometimes|string|max:50',
        ]);

        try {
            $seat = $this->seatService->update($id, $validated);
            return $this->successResponse(new SeatResource($seat), 'Seat updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function destroy($id)
    {
        try {
            $this->seatService->delete($id);
            return $this->successResponse(null, 'Seat deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}