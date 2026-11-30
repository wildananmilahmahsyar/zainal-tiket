@extends('booking-demo.layout')
@section('title', 'Pilih Metode Pembayaran')
@section('content')
<div class="mb-6">
    <p class="text-sm font-semibold text-blue-600">Langkah 2 dari 3 · Pembayaran dummy</p>
    <h1 class="text-3xl font-extrabold mt-1">Pilih Metode Pembayaran</h1>
    <p class="text-slate-500 mt-1">Simulasi ini tidak menerima uang sungguhan.</p>
</div>
<div class="grid lg:grid-cols-[minmax(0,1.5fr)_minmax(300px,1fr)] gap-6 items-start">
    <form class="card" method="POST" action="{{ route('booking.demo.request', $schedule) }}">
        @csrf
        <h2 class="font-bold text-lg mb-5">Metode Pembayaran</h2>
        <div class="space-y-3">
            @foreach($paymentMethods as $key => $label)
                <label class="border border-slate-200 rounded-xl p-4 flex items-center gap-3 cursor-pointer hover:border-blue-400 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50">
                    <input type="radio" name="payment_method" value="{{ $key }}" required @checked($loop->first)>
                    <span class="font-semibold">{{ $label }}</span>
                </label>
            @endforeach
        </div>
        <div class="flex justify-between gap-3 items-center mt-7">
            <a class="font-semibold text-sm text-blue-700" href="{{ route('booking.demo.detail', $schedule) }}">← Ubah Data</a>
            <button type="submit" class="btn btn-yellow">Request Pemesanan →</button>
        </div>
    </form>
    <aside class="card lg:sticky lg:top-5 space-y-3">
        <p class="uppercase text-xs font-bold text-sky-700">Detail Pesanan</p>
        <h2 class="text-xl font-extrabold">{{ $schedule->ship?->name }}</h2>
        <p class="text-sm">{{ $schedule->route?->departure_port }} → {{ $schedule->route?->arrival_port }}</p>
        <p class="text-sm font-semibold">{{ \Carbon\Carbon::parse($schedule->getRawOriginal('departure_time'), 'Asia/Makassar')->format('d M Y, H:i') }} WITA</p>
        <div class="border-t pt-3 space-y-2 text-sm">
            <div class="flex justify-between"><span>Kelas</span><strong class="capitalize">{{ $quote['ticket_class'] }}</strong></div>
            <div class="flex justify-between"><span>Penumpang</span><strong>{{ $quote['passenger_count'] }} orang</strong></div>
            <div class="flex justify-between"><span>Subtotal tiket</span><strong>Rp {{ number_format($quote['passenger_subtotal'], 0, ',', '.') }}</strong></div>
            <div class="flex justify-between"><span>Kendaraan {{ $quote['vehicle_category_name'] ? '(' . $quote['vehicle_category_name'] . ')' : '' }}</span><strong>Rp {{ number_format($quote['vehicle_fee'], 0, ',', '.') }}</strong></div>
        </div>
        <div class="border-t border-dashed pt-3 flex items-center justify-between">
            <span class="font-bold">Total Pembayaran</span>
            <strong class="text-xl text-orange-600">Rp {{ number_format($quote['total'], 0, ',', '.') }}</strong>
        </div>
    </aside>
</div>
@endsection
