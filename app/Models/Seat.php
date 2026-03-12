<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'row_id',
        'seat_number',
    ];

    public function row()
    {
        return $this->belongsTo(Row::class);
    }

    public function gameSeats()
    {
        return $this->hasMany(GameSeat::class);
    }
}