<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $name
 * @property string $city
 * @property string|null $address
 * @property int|null $total_capacity
 */
class StadiumResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'city' => $this->city,
            'address' => $this->address,
            'total_capacity' => $this->total_capacity,
            'blocks' => BlockResource::collection($this->whenLoaded('blocks')),
            'rows' => RowResource::collection($this->whenLoaded('rows')),
            'categories' => RowCategoryResource::collection($this->whenLoaded('rowCategories')),
        ];
    }
}