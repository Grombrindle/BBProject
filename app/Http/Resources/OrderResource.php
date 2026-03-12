<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $order_number
 * @property float $total_amount
 * @property string $status
 * @property string $ordered_at
 * @property \App\Models\User $user
 */
class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'total_amount' => $this->total_amount,
            'status' => $this->status,
            'ordered_at' => $this->ordered_at,
            'user' => new UserResource($this->whenLoaded('user')),
            'tickets' => TicketResource::collection($this->whenLoaded('tickets')),
        ];
    }
}