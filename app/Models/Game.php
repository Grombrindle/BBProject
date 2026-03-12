<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'home_team_id',
        'away_team_id',
        'stadium_id',
        'date_time',
        'status',
        'ticket_sale_start',
        'ticket_sale_end',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date_time' => 'datetime',
            'ticket_sale_start' => 'datetime',
            'ticket_sale_end' => 'datetime',
            'status' => 'string',
        ];
    }

    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function stadium()
    {
        return $this->belongsTo(Stadium::class);
    }

    public function officials()
    {
        return $this->belongsToMany(Official::class, 'game_official')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function prices()
    {
        return $this->hasMany(GamePrice::class);
    }

    public function gameSeats()
    {
        return $this->hasMany(GameSeat::class);
    }

    public function tickets()
    {
        return $this->hasManyThrough(Ticket::class, GameSeat::class);
    }
}