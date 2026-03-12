<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property float $price
 * @property \App\Models\RowCategory $rowCategory
 */
class GamePriceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => new RowCategoryResource($this->whenLoaded('rowCategory')),
            'price' => $this->price,
        ];
    }
}