<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $scanned_at
 * @property string $status
 */
class ScanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'scanned_at' => $this->scanned_at,
            'status' => $this->status,
            'scanner' => new UserResource($this->whenLoaded('scanner')),
        ];
    }
}