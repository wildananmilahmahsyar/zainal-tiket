<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'ship_id',
        'route_id',
        'departure_time',
        'price_adult',
        'price_baby',
        'price_executive_adult',
        'price_executive_baby',
    ];

    protected function casts(): array
    {
        return [
            'departure_time' => 'datetime',
            'price_adult' => 'decimal:2',
            'price_baby' => 'decimal:2',
            'price_executive_adult' => 'decimal:2',
            'price_executive_baby' => 'decimal:2',
        ];
    }

    public function ship(): BelongsTo
    {
        return $this->belongsTo(Ship::class);
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function vehiclePrices(): HasMany
    {
        return $this->hasMany(ScheduleVehiclePrice::class, 'schedule_id');
    }

    public function offersExecutive(): bool
    {
        return $this->price_executive_adult !== null && $this->price_executive_baby !== null;
    }
}
