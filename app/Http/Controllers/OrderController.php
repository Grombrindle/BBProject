<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Http\Resources\TicketResource;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class OrderController extends Controller
{

    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public static function getRoutes()
    {
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/orders', [OrderController::class, 'index']);
            Route::get('/orders/{id}', [OrderController::class, 'show']);
            Route::post('/orders', [OrderController::class, 'store']);
            Route::post('/orders/{order}/tickets', [OrderController::class, 'addTicket']);
            // Optionally cancel order
            Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel']);
        });
    }

    public function index(Request $request)
    {
        $filters = $request->only(['status']);
        $filters['user_id'] = $request->user()->id; // Only user's own orders
        $perPage = $request->get('per_page', 15);
        $orders = $this->orderService->list($filters, $perPage);
        return $this->paginatedResponse($orders, OrderResource::class);
    }

    public function show($id)
    {
        try {
            $order = $this->orderService->get($id);
            // Ensure user owns the order or is admin
            if ($order->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
                return $this->forbiddenResponse();
            }
            return $this->successResponse(new OrderResource($order), 'Order retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Usually order is created empty, then tickets added
            // No extra fields needed? Maybe payment method
            'payment_method' => 'nullable|string',
        ]);

        $data = [
            'user_id' => $request->user()->id,
            'total_amount' => 0,
            'status' => 'pending',
            'payment_method' => $validated['payment_method'] ?? null,
        ];

        try {
            $order = $this->orderService->create($data);
            return $this->successResponse(new OrderResource($order), 'Order created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function addTicket(Request $request, $order)
    {
        $validated = $request->validate([
            'game_seat_id' => 'required|exists:game_seats,id',
            'price' => 'required|numeric|min:0',
        ]);

        try {
            $ticket = $this->orderService->addTicket($order, $validated['game_seat_id'], $validated['price']);
            return $this->successResponse(new TicketResource($ticket), 'Ticket added to order');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function cancel($id)
    {
        try {
            $order = $this->orderService->get($id);
            if ($order->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
                return $this->forbiddenResponse();
            }
            // Implement cancellation logic (refund, release seats, etc.)
            $order->status = 'cancelled';
            $order->save();
            // Also mark tickets as refunded and release game seats?
            foreach ($order->tickets as $ticket) {
                $ticket->status = 'refunded';
                $ticket->save();
                $ticket->gameSeat->status = 'available';
                $ticket->gameSeat->save();
            }
            return $this->successResponse(null, 'Order cancelled');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}