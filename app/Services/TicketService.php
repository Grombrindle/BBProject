<?php

namespace App\Services;

use App\Models\Ticket;
use App\Repositories\TicketRepository;
use App\Repositories\ScanRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class TicketService
{
    protected $repository;
    protected $scanRepository;

    public function __construct(TicketRepository $repository, ScanRepository $scanRepository)
    {
        $this->repository = $repository;
        $this->scanRepository = $scanRepository;
    }

    public function get(int $id): Ticket
    {
        $ticket = $this->repository->find($id);
        if (!$ticket) {
            throw new \Exception("Ticket not found");
        }
        return $ticket;
    }

    public function create(array $data): Ticket
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Ticket
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $filters);
    }

    public function scanTicket($qrCode, $scannerUserId)
    {
        $ticket = $this->repository->findByQrCode($qrCode);
        if (!$ticket) {
            return $this->scanRepository->create([
                'ticket_id' => null,
                'scanner_user_id' => $scannerUserId,
                'status' => 'invalid'
            ]);
            // throw new \Exception("Invalid ticket");
        }

        if ($ticket->status === 'used') {
            $this->scanRepository->create([
                'ticket_id' => $ticket->id,
                'scanner_user_id' => $scannerUserId,
                'status' => 'already_used'
            ]);
            // throw new \Exception("Ticket already used");
        }

        if ($ticket->status !== 'active') {
            $this->scanRepository->create([
                'ticket_id' => $ticket->id,
                'scanner_user_id' => $scannerUserId,
                'status' => 'invalid'
            ]);
            // throw new \Exception("Ticket is not active");
        }

        // Mark as used
        $ticket->status = 'used';
        $ticket->used_at = now();
        $ticket->save();

        // Record scan
        $this->scanRepository->create([
            'ticket_id' => $ticket->id,
            'scanner_user_id' => $scannerUserId,
            'status' => 'success'
        ]);

        return $ticket;
    }
}