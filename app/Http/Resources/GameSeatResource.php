<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $status
 * @property \App\Models\Seat $seat
 */
class GameSeatResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'seat' => new SeatResource($this->whenLoaded('seat')),
            'ticket' => new TicketResource($this->whenLoaded('ticket')),
        ];
    }
}