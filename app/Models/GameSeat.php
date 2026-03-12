<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameSeat extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'seat_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
        ];
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }

    public function ticket()
    {
        return $this->hasOne(Ticket::class, 'game_seat_id');
    }
}