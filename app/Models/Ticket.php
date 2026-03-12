<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_seat_id',
        'order_id',
        'user_id',
        'ticket_code',
        'qr_code',
        'price_paid',
        'status',
        'used_at',
    ];

    protected function casts(): array
    {
        return [
            'price_paid' => 'decimal:2',
            'used_at' => 'datetime',
            'status' => 'string',
        ];
    }

    public function gameSeat()
    {
        return $this->belongsTo(GameSeat::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scan()
    {
        return $this->hasOne(Scan::class);
    }

    // Helper to get game via gameSeat
    public function game()
    {
        return $this->hasOneThrough(Game::class, GameSeat::class, 'id', 'id', 'game_seat_id', 'game_id');
    }

    public function seat()
    {
        return $this->hasOneThrough(Seat::class, GameSeat::class, 'id', 'id', 'game_seat_id', 'seat_id');
    }
}