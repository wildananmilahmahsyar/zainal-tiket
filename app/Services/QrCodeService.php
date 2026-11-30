<?php

namespace App\Services;

use App\Models\Passenger;
use Illuminate\Support\Facades\URL;

class QrCodeService
{
    protected $rsaService;

    public function __construct(RsaService $rsaService)
    {
        $this->rsaService = $rsaService;
    }

    /**
     * Generates the structured signed JSON payload for a passenger's ticket.
     */
    public function generatePayload(Passenger $passenger): string
    {
        $booking = $passenger->booking;
        $schedule = $booking->schedule;
        $route = $schedule->route;
        $ship = $schedule->ship;

        $ticketId = 'TKT-' . str_pad($passenger->id, 6, '0', STR_PAD_LEFT);
        $bookingCode = $booking->booking_code;
        $passengerName = $passenger->name;
        $scheduleStr = sprintf(
            "%s (%s) -> %s (%s) via %s at %s",
            $route->departure_port,
            $route->departure_port_code ?? 'DEP',
            $route->arrival_port,
            $route->arrival_port_code ?? 'ARR',
            $ship->name,
            $schedule->departure_time
        );

        // Construct the payload to be signed
        $signData = [
            'ticket_id' => $ticketId,
            'booking_code' => $bookingCode,
            'passenger' => $passengerName,
            'schedule' => $scheduleStr,
        ];

        // Format to deterministic JSON string for signing
        $signString = json_encode($signData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        // Sign the string
        $signature = $passenger->digital_signature;
        if (!$signature) {
            $signature = $this->rsaService->sign($signString);
            // Save it back to cache / database for consistency
            $passenger->digital_signature = $signature;
            $passenger->save();
        }

        // Return full structure
        $signData['signature'] = $signature;

        return json_encode($signData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
