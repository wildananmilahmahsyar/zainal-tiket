<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    use HasFactory;

    // Lengkap untuk penyimpanan melalui Booking::create() pada DemoBookingController.
    protected $fillable = [
        'schedule_id',
        'user_id',
        'booking_code',
        'customer_name',
        'customer_phone',
        'vehicle_category_id',
        'license_plate',
        'ticket_class',
        'travel_type',
        'passenger_count',
        'passenger_manifest',
        'total_price',
        'status',
        'payment_method',
        'payment_code',
        'checkout_token',
        'payment_due_at',
        'paid_at',
    ];

    protected $casts = [
        'customer_name' => 'encrypted',
        'customer_phone' => 'encrypted',
        'license_plate' => 'encrypted',
        'total_price' => 'decimal:2',
        'payment_due_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function passengers(): HasMany
    {
        return $this->hasMany(Passenger::class);
    }

    public function vehicleCategory(): BelongsTo
    {
        return $this->belongsTo(VehicleCategory::class);
    }
}
