<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'game_url',
        'description',
        'thumbnail',
        'is_active',
        
    ];

    public function histories()
    {
        return $this->hasMany(GameHistory::class);
    }
}