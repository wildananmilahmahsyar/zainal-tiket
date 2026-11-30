@extends('booking-demo.layout')
@section('title', 'Cek Booking')
@section('content')
<div class="max-w-xl mx-auto card mt-8 space-y-5">
    <div class="text-center">
        <p class="text-sm font-semibold text-sky-700">Pengecekan Pesanan</p>
        <h1 class="text-2xl font-extrabold mt-1">Cek Booking Tiket</h1>
        <p class="text-sm text-slate-500 mt-2">Masukkan kode booking yang tertera pada halaman berhasil.</p>
    </div>
    <form method="POST" action="{{ route('booking.lookup.search') }}" class="space-y-4">
        @csrf
        <label for="booking_code" class="label">Kode Booking</label>
        <input id="booking_code" name="booking_code" type="text" class="field font-mono tracking-wide uppercase" required minlength="12" maxlength="32" placeholder="Contoh: 9AF3C..." value="{{ old('booking_code') }}">
        <button class="btn btn-primary w-full" type="submit">Cari Pesanan →</button>
    </form>
</div>
@endsection
