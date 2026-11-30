<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Passenger extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'name',
        'identity_number',
        'phone_number', 
        'type',
        'digital_signature',
    ];

    protected $casts = [
        'name' => 'encrypted',
        'identity_number' => 'encrypted',
        'phone_number' => 'encrypted', 
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}