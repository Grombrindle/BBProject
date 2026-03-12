<?php

namespace App\Http\Controllers;

use App\Http\Resources\TicketResource;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class TicketController extends Controller
{

    protected $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    public static function getRoutes()
    {
        Route::get('/tickets', [TicketController::class, 'index'])->middleware('auth:sanctum');
        Route::get('/tickets/{id}', [TicketController::class, 'show'])->middleware('auth:sanctum');
        Route::post('/tickets/scan', [TicketController::class, 'scan']); // Can be public or with scanner auth
    }

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'game_id']);
        $filters['user_id'] = $request->user()->id; // Only user's own tickets
        $perPage = $request->get('per_page', 15);
        $tickets = $this->ticketService->list($filters, $perPage);
        return $this->paginatedResponse($tickets, TicketResource::class);
    }

    public function show($id)
    {
        try {
            $ticket = $this->ticketService->get($id);
            // Check ownership
            if ($ticket->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
                return $this->forbiddenResponse();
            }
            return $this->successResponse(new TicketResource($ticket), 'Ticket retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    public function scan(Request $request)
    {
        $validated = $request->validate([
            'qr_code' => 'required|string',
        ]);

        try {
            // Assume scanner is authenticated? If public, pass scanner user id as null or from token
            $scannerUserId = auth()->check() ? auth()->id() : null;
            $ticket = $this->ticketService->scanTicket($validated['qr_code'], $scannerUserId);
            return $this->successResponse(new TicketResource($ticket), 'Ticket scanned successfully');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}