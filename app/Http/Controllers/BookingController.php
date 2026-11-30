<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Passenger;
use App\Models\Schedule;
use App\Models\VehicleCategory;
use App\Models\ScheduleVehiclePrice;
use App\Services\QrCodeService;
use App\Services\RsaService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Show checkout form.
     */
    public function create(Request $request)
    {
        $scheduleId = $request->input('schedule_id');
        $schedule = Schedule::with(['route', 'ship'])->findOrFail($scheduleId);
        
        // Retrieve vehicle categories and their prices for this schedule
        $vehicleCategories = VehicleCategory::all();
        $prices = DB::table('schedule_vehicle_prices')
            ->where('schedule_id', $scheduleId)
            ->get()
            ->pluck('price', 'vehicle_category_id')
            ->toArray();

        return view('bookings.create', compact('schedule', 'vehicleCategories', 'prices'));
    }

    /**
     * Store booking transaction.
     */
    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'vehicle_category_id' => 'nullable|exists:vehicle_categories,id',
            'license_plate' => 'nullable|string|max:15|required_if:vehicle_category_id,2,3,4,5',
            'passengers' => 'required|array|min:1',
            'passengers.*.name' => 'required|string|max:255',
            'passengers.*.identity_number' => 'required|string|max:255',
            'passengers.*.type' => 'required|string|in:dewasa,bayi',
        ]);

        $scheduleId = $request->input('schedule_id');
        $schedule = Schedule::findOrFail($scheduleId);

        // Generate a unique booking code
        $bookingCode = 'ZB-' . strtoupper(Str::random(8));
        while (Booking::where('booking_code', $bookingCode)->exists()) {
            $bookingCode = 'ZB-' . strtoupper(Str::random(8));
        }

        // Calculate passenger price
        $totalPrice = 0.00;
        foreach ($request->input('passengers') as $pData) {
            if ($pData['type'] === 'dewasa') {
                $totalPrice += $schedule->price_adult;
            } else {
                $totalPrice += $schedule->price_baby;
            }
        }

        // Add vehicle price if selected
        $vehicleCategoryId = $request->input('vehicle_category_id');
        if ($vehicleCategoryId && $vehicleCategoryId != 1) { // 1 is Pejalan Kaki
            $vehiclePrice = DB::table('schedule_vehicle_prices')
                ->where('schedule_id', $scheduleId)
                ->where('vehicle_category_id', $vehicleCategoryId)
                ->value('price');
            
            $totalPrice += ($vehiclePrice ?? 0.00);
        }

        DB::beginTransaction();
        try {
            // Save booking (encrypted casts on model handle encryption automatically)
            $booking = Booking::create([
                'schedule_id' => $scheduleId,
                'booking_code' => $bookingCode,
                'customer_name' => $request->input('customer_name'),
                'customer_phone' => $request->input('customer_phone'),
                'vehicle_category_id' => $vehicleCategoryId,
                'license_plate' => $request->input('license_plate'),
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            // Save passengers
            foreach ($request->input('passengers') as $pData) {
                Passenger::create([
                    'booking_id' => $booking->id,
                    'name' => $pData['name'],
                    'identity_number' => $pData['identity_number'],
                    'type' => $pData['type'],
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Gagal memproses pemesanan: ' . $e->getMessage())->withInput();
        }

        return redirect()->route('bookings.show', $bookingCode);
    }

    /**
     * Show booking details & Electronic Tickets.
     */
    public function show($bookingCode, QrCodeService $qrCodeService)
    {
        $booking = Booking::with(['schedule.route', 'schedule.ship', 'passengers', 'vehicleCategory'])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        // If booking is paid, we generate QR payload for each passenger
        $tickets = [];
        if ($booking->status === 'paid') {
            foreach ($booking->passengers as $passenger) {
                // This triggers signature generation and saves it to passenger
                $payload = $qrCodeService->generatePayload($passenger);
                $tickets[$passenger->id] = $payload;
            }
        }

        return view('bookings.show', compact('booking', 'tickets'));
    }

    /**
     * Simulate payment success.
     */
    public function simulatePayment($bookingCode)
    {
        $booking = Booking::where('booking_code', $bookingCode)->firstOrFail();
        $booking->status = 'paid';
        $booking->save();

        return redirect()->route('bookings.show', $bookingCode)->with('status', 'Pembayaran berhasil disimulasikan!');
    }

    /**
     * Render the search booking form.
     */
    public function cekForm()
    {
        return view('bookings.cek');
    }

    /**
     * Process booking lookup.
     */
    public function cekProcess(Request $request)
    {
        $request->validate([
            'booking_code' => 'required|string',
            'customer_phone' => 'required|string',
        ]);

        $booking = Booking::where('booking_code', strtoupper($request->input('booking_code')))->first();

        // Check if phone matches the decrypted value
        if ($booking && $booking->customer_phone === $request->input('customer_phone')) {
            return redirect()->route('bookings.show', $booking->booking_code);
        }

        return back()->withErrors(['booking_code' => 'Kode booking atau nomor handphone tidak cocok.'])->withInput();
    }
}
