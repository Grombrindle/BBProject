<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Row extends Model
{
    use HasFactory;

    protected $fillable = [
        'stadium_id',
        'block_id',
        'row_category_id',
        'name',
        'capacity',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function stadium()
    {
        return $this->belongsTo(Stadium::class);
    }

    public function block()
    {
        return $this->belongsTo(Block::class);
    }

    public function category()
    {
        return $this->belongsTo(RowCategory::class, 'row_category_id');
    }

    public function seats()
    {
        return $this->hasMany(Seat::class);
    }
}