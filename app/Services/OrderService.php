<?php

namespace App\Services;

use App\Models\Order;
use App\Repositories\OrderRepository;
use App\Repositories\TicketRepository;
use App\Repositories\GameSeatRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class OrderService
{
    protected $repository;
    protected $ticketRepository;
    protected $gameSeatService;

    public function __construct(
        OrderRepository $repository,
        TicketRepository $ticketRepository,
        GameSeatService $gameSeatService
    ) {
        $this->repository = $repository;
        $this->ticketRepository = $ticketRepository;
        $this->gameSeatService = $gameSeatService;
    }

    public function get(int $id): Order
    {
        $order = $this->repository->find($id);
        if (!$order) {
            throw new \Exception("Order not found");
        }
        return $order;
    }

    public function create(array $data): Order
    {
        // Generate unique order number
        $data['order_number'] = 'ORD-' . strtoupper(Str::random(10));
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Order
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $order = $this->get($id);
        // Refund tickets? Or prevent deletion
        if ($order->tickets()->exists()) {
            throw new \Exception("Cannot delete order with associated tickets");
        }
        return $this->repository->delete($id);
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $filters);
    }

    public function addTicket($orderId, $gameSeatId, $price)
    {
        $order = $this->get($orderId);
        $gameSeat = $this->gameSeatService->reserveSeat($gameSeatId, $orderId);

        // Generate ticket code and QR
        $ticketData = [
            'game_seat_id' => $gameSeatId,
            'order_id' => $orderId,
            'user_id' => $order->user_id,
            'ticket_code' => 'TCK-' . strtoupper(Str::random(12)),
            'qr_code' => 'QR-' . strtoupper(Str::random(16)),
            'price_paid' => $price,
            'status' => 'active',
        ];

        $ticket = $this->ticketRepository->create($ticketData);

        // Update game seat to sold
        $this->gameSeatService->markSold($gameSeatId);

        // Update order total
        $order->total_amount += $price;
        $order->save();

        return $ticket;
    }
}