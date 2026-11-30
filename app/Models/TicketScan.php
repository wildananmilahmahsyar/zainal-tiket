<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketScan extends Model
{
    use HasFactory;

    protected $fillable = [
        'passenger_id',
        'scanned_at',
        'officer_id',
        'device',
        'ip_address',
        'validation_result',
        'scanned_payload',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    public function passenger()
    {
        return $this->belongsTo(Passenger::class);
    }

    public function officer()
    {
        return $this->belongsTo(User::class, 'officer_id');
    }
}
