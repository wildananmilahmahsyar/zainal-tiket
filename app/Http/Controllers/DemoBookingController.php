<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\VehicleCategory;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Checkout dan pembayaran SIMULASI untuk pengujian lokal.
 * Tidak memproses dana, tidak menerbitkan tiket kapal resmi.
 */
class DemoBookingController extends Controller
{
    private const PAYMENT_METHODS = [
        'bank_demo' => 'Virtual Account (Simulasi)',
        'qris_demo' => 'QRIS (Simulasi)',
        'transfer_demo' => 'Transfer Bank (Simulasi)',
    ];

    private function draftKey(Schedule $schedule): string
    {
        return 'demo_booking_draft_' . $schedule->getKey();
    }

    private function fetchSchedule(Schedule $schedule): Schedule
    {
        return $schedule->loadMissing(['ship', 'route', 'vehiclePrices.vehicleCategory']);
    }

    private function assertFutureSchedule(Schedule $schedule): void
    {
        // Nilai DATETIME keberangkatan di demo diperlakukan sebagai waktu lokal WITA.
        if (Carbon::parse($schedule->getRawOriginal('departure_time'), 'Asia/Makassar')->lessThanOrEqualTo(now('Asia/Makassar'))) {
            throw ValidationException::withMessages([
                'schedule' => 'Jadwal ini sudah berlalu. Pilih jadwal keberangkatan lain.',
            ]);
        }
    }

    private function quote(Schedule $schedule, array $draft): array
    {
        $schedule = $this->fetchSchedule($schedule);
        $class = $draft['ticket_class'] ?? 'reguler';
        $travelType = $draft['travel_type'] ?? 'pejalan';
        $passengerCount = (int) ($draft['passenger_count'] ?? 1);

        if (!in_array($class, ['reguler', 'eksekutif'], true) || $passengerCount < 1 || $passengerCount > 10) {
            throw ValidationException::withMessages(['ticket_class' => 'Pilihan kelas atau jumlah penumpang tidak valid.']);
        }

        $rawFare = $class === 'eksekutif' ? $schedule->price_executive_adult : $schedule->price_adult;
        if ($rawFare === null || ($class === 'eksekutif' && !$schedule->offersExecutive())) {
            throw ValidationException::withMessages(['ticket_class' => 'Kelas Eksekutif belum tersedia untuk jadwal ini.']);
        }
        $adultFare = (int) round((float) $rawFare);
        $vehicleFee = 0;
        $vehicleCategoryName = null;

        if ($travelType === 'kendaraan') {
            if (!$schedule->ship || !$schedule->ship->supports_vehicles) {
                throw ValidationException::withMessages(['travel_type' => 'Kapal ini tidak melayani kendaraan.']);
            }
            $categoryId = (int) ($draft['vehicle_category_id'] ?? 0);
            $vehiclePrice = $schedule->vehiclePrices->firstWhere('vehicle_category_id', $categoryId);
            if (!$vehiclePrice) {
                throw ValidationException::withMessages(['vehicle_category_id' => 'Tarif kategori kendaraan ini tidak tersedia untuk jadwal tersebut.']);
            }
            $vehicleFee = (int) round((float) $vehiclePrice->price);
            $vehicleCategoryName = $vehiclePrice->vehicleCategory?->name;
            if (preg_match('/pejalan|jalan kaki/i', $vehicleCategoryName ?? '')) {
                throw ValidationException::withMessages(['vehicle_category_id' => 'Pejalan kaki bukan kategori kendaraan.']);
            }
            if (empty($draft['license_plate'])) {
                throw ValidationException::withMessages(['license_plate' => 'Nomor kendaraan wajib diisi.']);
            }
        } elseif ($travelType !== 'pejalan') {
            throw ValidationException::withMessages(['travel_type' => 'Jenis pengguna jasa tidak valid.']);
        }

        return [
            'adult_fare' => $adultFare,
            'passenger_count' => $passengerCount,
            'passenger_subtotal' => $adultFare * $passengerCount,
            'vehicle_fee' => $vehicleFee,
            'vehicle_category_name' => $vehicleCategoryName,
            'total' => ($adultFare * $passengerCount) + $vehicleFee,
            'ticket_class' => $class,
        ];
    }

    public function detail(Request $request, Schedule $schedule): View
    {
        $schedule = $this->fetchSchedule($schedule);
        $this->assertFutureSchedule($schedule);
        $draft = session($this->draftKey($schedule), []);

        $initialClass = $draft['ticket_class'] ?? ($request->query('class') === 'eksekutif' ? 'eksekutif' : 'reguler');
        $initialType = $draft['travel_type'] ?? ($request->query('type') === 'kendaraan' ? 'kendaraan' : 'pejalan');
        $initialCount = (int) ($draft['passenger_count'] ?? $request->query('passengers', 1));
        $initialCount = max(1, min($initialCount, 10));

        if ($initialClass === 'eksekutif' && !$schedule->offersExecutive()) {
            abort(422, 'Kelas Eksekutif tidak tersedia untuk jadwal ini. Pilih kelas Reguler atau jadwal lain.');
        }
        if ($initialType === 'kendaraan' && !$schedule->ship?->supports_vehicles) {
            abort(422, 'Jadwal kapal ini tidak melayani kendaraan. Pilih kapal lain.');
        }

        return view('booking-demo.detail', compact('schedule', 'draft', 'initialClass', 'initialType', 'initialCount'));
    }

    public function saveDetails(Request $request, Schedule $schedule): RedirectResponse
    {
        $schedule = $this->fetchSchedule($schedule);
        $this->assertFutureSchedule($schedule);

        $data = $request->validate([
            'customer_phone' => ['required', 'string', 'regex:/^[0-9+() .-]{8,22}$/'],
            'ticket_class' => ['required', Rule::in(['reguler', 'eksekutif'])],
            'travel_type' => ['required', Rule::in(['pejalan', 'kendaraan'])],
            'passenger_count' => ['required', 'integer', 'min:1', 'max:10'],
            'passenger_names' => ['required', 'array', 'min:1', 'max:10'],
            'passenger_names.*' => ['required', 'string', 'max:255'],
            'vehicle_category_id' => ['required_if:travel_type,kendaraan', 'nullable', 'integer', 'exists:vehicle_categories,id'],
            'license_plate' => ['required_if:travel_type,kendaraan', 'nullable', 'string', 'max:24'],
        ]);

        if (count($data['passenger_names']) !== (int) $data['passenger_count']) {
            throw ValidationException::withMessages(['passenger_names' => 'Jumlah nama penumpang harus sama dengan jumlah tiket.']);
        }

        $data['passenger_names'] = array_values(array_map('trim', $data['passenger_names']));
        if (in_array('', $data['passenger_names'], true)) {
            throw ValidationException::withMessages(['passenger_names' => 'Semua nama penumpang wajib diisi.']);
        }
        if ($data['travel_type'] === 'pejalan') {
            $data['vehicle_category_id'] = null;
            $data['license_plate'] = null;
        }

        $this->quote($schedule, $data); // Validasi harga dan dukungan kendaraan oleh server.
        $data['user_id'] = Auth::id();
        $data['schedule_id'] = (int) $schedule->getKey();
        $data['checkout_token'] = bin2hex(random_bytes(24));
        session([$this->draftKey($schedule) => $data]);

        return redirect()->route('booking.demo.payment', $schedule);
    }

    private function currentDraft(Schedule $schedule): array
    {
        $draft = session($this->draftKey($schedule), []);
        if (!$draft || (int) ($draft['user_id'] ?? 0) !== (int) Auth::id()
            || (int) ($draft['schedule_id'] ?? 0) !== (int) $schedule->getKey()) {
            throw ValidationException::withMessages(['booking' => 'Data pemesanan belum tersedia. Isi detail tiket terlebih dahulu.']);
        }
        return $draft;
    }

    public function payment(Schedule $schedule): View|RedirectResponse
    {
        $schedule = $this->fetchSchedule($schedule);
        try {
            $draft = $this->currentDraft($schedule);
            $this->assertFutureSchedule($schedule);
            $quote = $this->quote($schedule, $draft);
        } catch (ValidationException $exception) {
            return redirect()->route('booking.demo.detail', $schedule)->withErrors($exception->errors());
        }

        return view('booking-demo.payment', [
            'schedule' => $schedule,
            'draft' => $draft,
            'quote' => $quote,
            'paymentMethods' => self::PAYMENT_METHODS,
        ]);
    }

    private function uniqueCode(string $column, callable $generate): string
    {
        for ($i = 0; $i < 6; $i++) {
            $code = $generate();
            if (!DB::table('bookings')->where($column, $code)->exists()) {
                return $code;
            }
        }
        throw new \RuntimeException('Gagal membuat kode unik. Coba lagi.');
    }

    public function requestBooking(Request $request, Schedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(array_keys(self::PAYMENT_METHODS))],
        ]);
        $draft = $this->currentDraft($schedule);

        $code = DB::transaction(function () use ($schedule, $draft, $validated): string {
            // Seluruh pembuatan pesanan memakai satu transaksi; jadwal dikunci saat menghitung kapasitas.
            $locked = Schedule::query()->lockForUpdate()->findOrFail($schedule->getKey());
            // Token unik menjaga request ulang tidak membuat dua pesanan.
            $existing = DB::table('bookings')->where('checkout_token', $draft['checkout_token'])->first();
            if ($existing) {
                return $existing->booking_code;
            }
            $this->assertFutureSchedule($locked);
            $quote = $this->quote($locked, $draft);
            $alreadyBooked = (int) DB::table('bookings')
                ->where('schedule_id', $locked->getKey())
                ->where(function ($query): void {
                    $query->whereIn('status', ['paid', 'confirmed', 'pending'])
                        ->orWhere(function ($pending): void {
                            $pending->where('status', 'pending_payment')
                                ->where('payment_due_at', '>', now());
                        });
                })
                ->sum('passenger_count');

            if (($alreadyBooked + (int) $draft['passenger_count']) > (int) $locked->ship->capacity) {
                throw ValidationException::withMessages([
                    'passenger_count' => 'Kursi yang tersedia tidak cukup untuk jumlah penumpang ini.',
                ]);
            }

            $bookingCode = $this->uniqueCode('booking_code', fn () => strtoupper(bin2hex(random_bytes(10))));
            $paymentCode = $this->uniqueCode('payment_code', fn () => (string) random_int(100000000000, 999999999999));
            Booking::create([
                'schedule_id' => $locked->getKey(),
                'user_id' => Auth::id(),
                'booking_code' => $bookingCode,
                'customer_name' => $draft['passenger_names'][0],
                'customer_phone' => $draft['customer_phone'],
                'vehicle_category_id' => $draft['travel_type'] === 'kendaraan' ? $draft['vehicle_category_id'] : null,
                'license_plate' => $draft['travel_type'] === 'kendaraan' ? $draft['license_plate'] : null,
                'ticket_class' => $draft['ticket_class'],
                'travel_type' => $draft['travel_type'],
                'passenger_count' => $draft['passenger_count'],
                'passenger_manifest' => json_encode($draft['passenger_names'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                'total_price' => $quote['total'],
                'status' => 'pending_payment',
                'payment_method' => $validated['payment_method'],
                'payment_code' => $paymentCode,
                'checkout_token' => $draft['checkout_token'],
                'payment_due_at' => now()->addMinutes(30),
            ]);
            return $bookingCode;
        }, 3);

        session()->forget($this->draftKey($schedule));
        return redirect()->route('booking.demo.receipt', ['code' => $code]);
    }

    private function bookingByCode(string $code): Booking
    {
        return Booking::query()->where('booking_code', $code)->firstOrFail();
    }

    private function refreshExpired(Booking $booking): Booking
    {
        if ($booking->status === 'pending_payment' && $booking->payment_due_at !== null
            && Carbon::parse($booking->payment_due_at)->lessThanOrEqualTo(now())) {
            DB::table('bookings')->where('id', $booking->id)
                ->where('status', 'pending_payment')
                ->where('payment_due_at', '<=', now())
                ->update(['status' => 'expired', 'updated_at' => now()]);
            return $this->bookingByCode($booking->booking_code);
        }
        return $booking;
    }

    private function bookingViewData(Booking $booking): array
    {
        $schedule = Schedule::with(['ship', 'route'])->findOrFail($booking->schedule_id);
        $vehicleCategoryName = $booking->vehicle_category_id
            ? VehicleCategory::query()->find($booking->vehicle_category_id)?->name : null;
        return [
            'booking' => $booking,
            'schedule' => $schedule,
            'names' => json_decode($booking->passenger_manifest ?? '[]', true) ?: [],
            'vehicleCategoryName' => $vehicleCategoryName,
            'paymentMethods' => self::PAYMENT_METHODS,
        ];
    }

    public function receipt(string $code): View
    {
        $booking = $this->refreshExpired($this->bookingByCode($code));
        abort_unless((int) $booking->user_id === (int) Auth::id(), 403);
        return view('booking-demo.receipt', $this->bookingViewData($booking));
    }

    public function simulatePayment(string $code): RedirectResponse
    {
        abort_unless(app()->environment('local'), 403, 'Simulasi pembayaran hanya boleh di lingkungan lokal.');

        DB::transaction(function () use ($code): void {
            $booking = DB::table('bookings')->where('booking_code', $code)->lockForUpdate()->firstOrFail();
            abort_unless((int) $booking->user_id === (int) Auth::id(), 403);
            if ($booking->status !== 'pending_payment') {
                throw ValidationException::withMessages(['payment' => 'Pesanan tidak sedang menunggu pembayaran.']);
            }
            if (!$booking->payment_due_at || Carbon::parse($booking->payment_due_at)->lessThanOrEqualTo(now())) {
                // Status expired akan disinkronkan pada pemuatan halaman; jangan update lalu rollback dalam transaksi.
                throw ValidationException::withMessages(['payment' => 'Batas pembayaran sudah lewat. Buat pesanan baru.']);
            }
            DB::table('bookings')->where('id', $booking->id)->update([
                'status' => 'paid', 'paid_at' => now(), 'updated_at' => now(),
            ]);
        }, 3);

        return redirect()->route('booking.demo.receipt', ['code' => $code])->with('success', 'Pembayaran simulasi telah dicatat. Tidak ada uang sungguhan yang diproses.');
    }

    public function lookupForm(): View
    {
        return view('booking-demo.lookup');
    }

    public function lookupSearch(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'booking_code' => ['required', 'string', 'alpha_num', 'min:12', 'max:32'],
        ]);
        $code = strtoupper($data['booking_code']);
        if (!DB::table('bookings')->where('booking_code', $code)->exists()) {
            return back()->withErrors(['booking_code' => 'Kode booking tidak ditemukan.'])->onlyInput('booking_code');
        }
        return redirect()->route('booking.lookup.show', ['code' => $code]);
    }

    public function lookupShow(string $code): View
    {
        $booking = $this->refreshExpired($this->bookingByCode(strtoupper($code)));
        return view('booking-demo.lookup-show', $this->bookingViewData($booking));
    }

    public function printTicket(string $code): View
    {
        $booking = $this->refreshExpired($this->bookingByCode(strtoupper($code)));
        abort_unless(in_array($booking->status, ['paid', 'confirmed'], true), 403, 'Tiket hanya dapat dicetak setelah pembayaran berhasil.');
        return view('booking-demo.print', $this->bookingViewData($booking));
    }
}
