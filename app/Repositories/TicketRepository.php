<?php

namespace App\Repositories;

use App\Models\Ticket;
use Illuminate\Pagination\LengthAwarePaginator;

class TicketRepository
{
    public function find(int $id): ?Ticket
    {
        return Ticket::with(['gameSeat.seat.row', 'order', 'user'])->find($id);
    }

    public function create(array $data): Ticket
    {
        return Ticket::create($data);
    }

    public function update(int $id, array $data): Ticket
    {
        $ticket = $this->find($id);
        if (!$ticket) {
            throw new \Exception("Ticket not found");
        }
        $ticket->update($data);
        return $ticket->fresh();
    }

    public function delete(int $id): bool
    {
        $ticket = $this->find($id);
        if (!$ticket) {
            throw new \Exception("Ticket not found");
        }
        return $ticket->delete();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Ticket::with(['gameSeat.game', 'user']);
        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (isset($filters['game_id'])) {
            $query->whereHas('gameSeat', fn($q) => $q->where('game_id', $filters['game_id']));
        }
        return $query->paginate($perPage);
    }
}