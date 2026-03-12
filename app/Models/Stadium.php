<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stadium extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'city',
        'address',
        'total_capacity',
    ];

    public function blocks()
    {
        return $this->hasMany(Block::class);
    }

    public function rows()
    {
        return $this->hasMany(Row::class);
    }

    public function rowCategories()
    {
        return $this->hasMany(RowCategory::class);
    }

    public function games()
    {
        return $this->hasMany(Game::class);
    }
}