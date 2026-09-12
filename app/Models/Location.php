<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['name', 'type', 'historical_context', 'description'];

    public function characters()
    {
        return $this->belongsToMany(Character::class)
            ->withPivot('role')
            ->withTimestamps();
    }
}
