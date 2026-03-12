<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class GameOfficial extends Pivot
{
    protected $table = 'game_official';

    protected $fillable = [
        'game_id',
        'official_id',
        'role',
    ];

    protected function casts(): array
    {
        return [
            'role' => 'string',
        ];
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function official()
    {
        return $this->belongsTo(Official::class);
    }
}