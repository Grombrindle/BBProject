<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $ticket_code
 * @property string $qr_code
 * @property float $price_paid
 * @property string $status
 * @property string|null $used_at
 */
class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ticket_code' => $this->ticket_code,
            'qr_code' => $this->qr_code,
            'price_paid' => $this->price_paid,
            'status' => $this->status,
            'used_at' => $this->used_at,
            'game_seat' => new GameSeatResource($this->whenLoaded('gameSeat')),
            'order' => new OrderResource($this->whenLoaded('order')),
            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
}