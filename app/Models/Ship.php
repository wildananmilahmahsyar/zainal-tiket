<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ship extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'capacity',
        'image',
        'ship_type',
        'supports_vehicles',
    ];

    protected function casts(): array
    {
        return ['supports_vehicles' => 'boolean'];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
