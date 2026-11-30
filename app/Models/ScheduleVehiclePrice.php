<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleVehiclePrice extends Model
{
    protected $fillable = [
        'schedule_id',
        'vehicle_category_id',
        'price',
    ];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function vehicleCategory(): BelongsTo
    {
        return $this->belongsTo(VehicleCategory::class);
    }
}
