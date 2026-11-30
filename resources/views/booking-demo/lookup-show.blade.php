@extends('booking-demo.layout')
@section('title', 'Detail Booking')
@section('content')
<div class="max-w-3xl mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div><p class="text-sm font-semibold text-blue-700">Pencarian Booking</p><h1 class="text-3xl font-extrabold">Detail Pesanan</h1></div>
        <span class="rounded-full px-4 py-2 text-xs font-bold uppercase {{ in_array($booking->status, ['paid','confirmed'], true) ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-900' }}">{{ str_replace('_', ' ', $booking->status) }}</span>
    </div>
    <div class="card space-y-5">
        <div class="grid md:grid-cols-2 gap-4">
            <div><p class="text-xs font-bold text-slate-500">KODE BOOKING</p><p class="font-mono text-lg font-bold break-all">{{ $booking->booking_code }}</p></div>
            <div><p class="text-xs font-bold text-slate-500">TOTAL</p><p class="text-xl font-extrabold text-orange-600">Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</p></div>
        </div>
        <div class="border-t pt-4 space-y-2 text-sm">
            <p><strong>Kapal:</strong> {{ $schedule->ship?->name }}</p>
            <p><strong>Rute:</strong> {{ $schedule->route?->departure_port }} → {{ $schedule->route?->arrival_port }}</p>
            <p><strong>Keberangkatan:</strong> {{ \Carbon\Carbon::parse($schedule->getRawOriginal('departure_time'), 'Asia/Makassar')->format('d M Y H:i') }} WITA</p>
            <p><strong>Kelas:</strong> {{ ucfirst($booking->ticket_class ?? 'Reguler') }}</p>
            <p><strong>Jumlah penumpang:</strong> {{ $booking->passenger_count }}</p>
            <p><strong>Nama penumpang:</strong> {{ implode(', ', $names) }}</p>
            @if($vehicleCategoryName)<p><strong>Kendaraan:</strong> {{ $vehicleCategoryName }} / {{ $booking->license_plate }}</p>@endif
            <p><strong>Status:</strong> {{ str_replace('_', ' ', $booking->status) }}</p>
        </div>
        @if(in_array($booking->status, ['paid','confirmed'], true))
            <a href="{{ route('booking.lookup.print', ['code' => $booking->booking_code]) }}" class="btn btn-primary w-full">🖨 Cetak Tiket Uji</a>
        @else
            <p class="rounded-xl bg-amber-50 border border-amber-200 text-amber-900 p-3 text-sm">Tiket belum bisa dicetak sebelum status pembayaran berubah menjadi lunas.</p>
        @endif
    </div>
    <a class="inline-block text-sm font-bold text-blue-700" href="{{ route('booking.lookup') }}">← Cek kode booking lain</a>
</div>
@endsection
