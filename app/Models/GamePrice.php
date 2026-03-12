<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GamePrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'row_category_id',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function rowCategory()
    {
        return $this->belongsTo(RowCategory::class);
    }
}