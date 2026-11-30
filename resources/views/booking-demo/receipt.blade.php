@extends('booking-demo.layout')
@section('title', 'Pemesanan Diterima')
@section('content')
<div class="max-w-3xl mx-auto text-center space-y-5">
    <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-700 mx-auto flex items-center justify-center text-4xl">✓</div>
    <p class="text-sm font-bold uppercase text-blue-600">Langkah 3 dari 3 · Pemesanan dibuat</p>
    <h1 class="text-3xl font-extrabold">Terima Kasih atas Pesanan Anda</h1>
    <p class="text-slate-600">Request tiket berhasil dicatat. Silakan selesaikan pembayaran simulasi sebelum batas waktunya.</p>
    <div class="card text-left space-y-5">
        <div class="grid md:grid-cols-2 gap-4">
            <div class="bg-slate-50 rounded-xl p-4"><p class="text-xs font-bold text-slate-500">KODE PEMBAYARAN SIMULASI</p><p class="font-mono text-xl font-extrabold mt-2 break-all">{{ $booking->payment_code }}</p></div>
            <div class="bg-slate-50 rounded-xl p-4"><p class="text-xs font-bold text-slate-500">KODE BOOKING</p><p class="font-mono text-lg font-extrabold mt-2 break-all">{{ $booking->booking_code }}</p></div>
        </div>
        <div class="text-sm border-t pt-4 space-y-1">
            <p><strong>Kapal:</strong> {{ $schedule->ship?->name }}</p>
            <p><strong>Rute:</strong> {{ $schedule->route?->departure_port }} → {{ $schedule->route?->arrival_port }}</p>
            <p><strong>Berangkat:</strong> {{ \Carbon\Carbon::parse($schedule->getRawOriginal('departure_time'), 'Asia/Makassar')->format('d M Y H:i') }} WITA</p>
            <p><strong>Kelas:</strong> {{ ucfirst($booking->ticket_class ?? 'reguler') }}</p>
            @if($vehicleCategoryName)<p><strong>Kendaraan:</strong> {{ $vehicleCategoryName }} {{ $booking->license_plate }}</p>@endif
        </div>
        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <div><p class="text-slate-500">Status</p><p class="font-bold uppercase">{{ str_replace('_', ' ', $booking->status) }}</p></div>
            <div><p class="text-slate-500">Batas waktu pembayaran (WITA)</p><p class="font-bold">{{ $booking->payment_due_at ? \Carbon\Carbon::parse($booking->payment_due_at)->timezone('Asia/Makassar')->format('d M Y, H:i') : '—' }}</p></div>
            <div><p class="text-slate-500">Metode</p><p class="font-bold">{{ $paymentMethods[$booking->payment_method] ?? '—' }}</p></div>
            <div><p class="text-slate-500">Total</p><p class="font-bold text-orange-600">Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</p></div>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-950 text-sm">
            <strong>Simulasi saja.</strong> Jangan transfer uang ke kode di atas. Tidak ada integrasi bank atau QRIS sungguhan.
        </div>
        @if($booking->status === 'pending_payment')
            @if(app()->environment('local'))
                <form method="POST" action="{{ route('booking.demo.simulate', ['code' => $booking->booking_code]) }}" onsubmit="return confirm('Catat pembayaran SIMULASI sebagai lunas? Tidak ada transaksi uang sungguhan.');">
                    @csrf
                    <button class="btn btn-primary w-full" type="submit">Simulasikan Pembayaran Berhasil</button>
                </form>
            @endif
        @elseif($booking->status === 'paid' || $booking->status === 'confirmed')
            <p class="rounded-xl bg-emerald-50 text-emerald-900 px-4 py-3 font-semibold">Pembayaran dummy tercatat lunas. Tiket uji siap dicetak.</p>
        @else
            <p class="rounded-xl bg-red-50 text-red-900 px-4 py-3 font-semibold">Batas pembayaran habis atau pesanan tidak aktif. Silakan membuat pesanan baru.</p>
        @endif
    </div>
    <div class="flex flex-wrap justify-center gap-3">
        <a class="btn btn-yellow" href="{{ route('booking.lookup') }}">Cek Booking</a>
        <a class="btn border border-slate-300" href="{{ route('booking.lookup.show', ['code' => $booking->booking_code]) }}">Lihat Status Pesanan</a>
    </div>
</div>
@endsection
