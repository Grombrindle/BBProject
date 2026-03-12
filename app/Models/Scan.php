<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scan extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'scanned_at',
        'scanner_user_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'scanned_at' => 'datetime',
            'status' => 'string',
        ];
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function scanner()
    {
        return $this->belongsTo(User::class, 'scanner_user_id');
    }
}