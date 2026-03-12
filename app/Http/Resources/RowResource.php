<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $name
 * @property int $capacity
 * @property int|null $sort_order
 * @property \App\Models\Block|null $block
 * @property \App\Models\RowCategory|null $category
 */
class RowResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'capacity' => $this->capacity,
            'sort_order' => $this->sort_order,
            'block' => new BlockResource($this->whenLoaded('block')),
            'category' => new RowCategoryResource($this->whenLoaded('category')),
            'seats' => SeatResource::collection($this->whenLoaded('seats')),
        ];
    }
}