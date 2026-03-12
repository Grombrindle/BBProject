<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RowCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'stadium_id',
        'name',
        'description',
    ];

    public function stadium()
    {
        return $this->belongsTo(Stadium::class);
    }

    public function rows()
    {
        return $this->hasMany(Row::class);
    }

    public function gamePrices()
    {
        return $this->hasMany(GamePrice::class);
    }
}