<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $date_time
 * @property string $status
 * @property string|null $ticket_sale_start
 * @property string|null $ticket_sale_end
 * @property string|null $notes
 * @property \App\Models\Team $homeTeam
 * @property \App\Models\Team $awayTeam
 * @property \App\Models\Stadium $stadium
 */
class GameResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'date_time' => $this->date_time,
            'status' => $this->status,
            'ticket_sale_start' => $this->ticket_sale_start,
            'ticket_sale_end' => $this->ticket_sale_end,
            'notes' => $this->notes,
            'home_team' => new TeamResource($this->whenLoaded('homeTeam')),
            'away_team' => new TeamResource($this->whenLoaded('awayTeam')),
            'stadium' => new StadiumResource($this->whenLoaded('stadium')),
            'officials' => OfficialResource::collection($this->whenLoaded('officials')),
            'prices' => GamePriceResource::collection($this->whenLoaded('prices')),
        ];
    }
}