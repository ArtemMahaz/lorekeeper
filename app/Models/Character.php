<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    /** @use HasFactory<\Database\Factories\CharacterFactory> */
    use HasFactory;
    protected $fillable = [
        'first_name',
        'last_name',
        'alias',
        'biography',
        'status',
    ];
    public function locations()
    {
        return $this->belongsToMany(Location::class)
            ->withPivot('role')
            ->withTimestamps();
    }
}
