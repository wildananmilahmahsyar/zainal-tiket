<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'departure_port',
        'arrival_port',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}