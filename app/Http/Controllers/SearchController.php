<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

/**
 * Opsional: filter kelas layanan dan kendaraan pada pencarian.
 * Perhatian: waktu "check-in" tidak disamakan otomatis dengan jam keberangkatan.
 */
class SearchController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'origin' => ['nullable', 'string', 'max:255'],
            'destination' => ['nullable', 'string', 'max:255'],
            'date' => ['nullable', 'date'],
            'time' => ['nullable', 'date_format:H:i'],
            'class' => ['nullable', 'in:reguler,eksekutif'],
            'type' => ['nullable', 'in:pejalan,kendaraan'],
            'passengers' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        $origin = $data['origin'] ?? null;
        $destination = $data['destination'] ?? null;
        $date = $data['date'] ?? null;
        $ticketClass = $data['class'] ?? null;
        $travelType = $data['type'] ?? null;
        $time = $data['time'] ?? null;
        $passengers = (int) ($data['passengers'] ?? 1);

        $query = Schedule::query()->with(['ship', 'route']);

        if ($origin) {
            $query->whereHas('route', fn ($q) => $q->where('departure_port', $origin));
        }
        if ($destination) {
            $query->whereHas('route', fn ($q) => $q->where('arrival_port', $destination));
        }
        if ($date) {
            $query->whereDate('departure_time', $date);
        }
        if ($ticketClass === 'eksekutif') {
            $query->whereNotNull('price_executive_adult')->whereNotNull('price_executive_baby');
        }
        if ($travelType === 'kendaraan') {
            $query->whereHas('ship', fn ($q) => $q->where('supports_vehicles', true))
                ->whereHas('vehiclePrices', fn ($q) => $q->where('price', '>=', 0));
        }
        if ($passengers > 1) {
            $query->whereHas('ship', fn ($q) => $q->where('capacity', '>=', $passengers));
        }

        // Param 'time' adalah rencana CHECK-IN, bukan waktu keberangkatan.
        // Belum difilter sebelum kebijakan minimal jeda check-in ditentukan.
        $routes = $query->orderBy('departure_time')->get();

        return view('results', compact(
            'routes', 'origin', 'destination', 'date', 'ticketClass',
            'travelType', 'time', 'passengers'
        ));
    }
}
