<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Pemesanan Tiket') — ZainalTicket</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: system-ui, -apple-system, Segoe UI, sans-serif; }
        .field { width:100%; border:1px solid #cbd5e1; border-radius:.75rem; padding:.75rem; background:white; }
        .field:focus {outline:2px solid #bfdbfe; border-color:#2563eb;}
        .label {font-weight:650; display:block; font-size:.83rem; margin-bottom:.4rem; color:#334155;}
        .card {border:1px solid #e2e8f0; border-radius:1.25rem; background:#fff; padding:1.35rem; box-shadow:0 8px 35px #0f172a0b;}
        .btn {display:inline-flex; align-items:center; justify-content:center; border-radius:.75rem; padding:.8rem 1.35rem; font-weight:700;}
        .btn-primary {background:#0b64ac;color:white;}
        .btn-yellow {background:#facc15;color:#173765;}
        @media print { .no-print {display:none !important;} body {background:white!important;} .card {box-shadow:none;} }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    <header class="bg-white shadow-sm border-b no-print">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="text-xl font-extrabold text-sky-900">⛴ ZainalTicket</a>
            <nav class="flex gap-5 text-sm font-semibold text-slate-600">
                <a class="hover:text-blue-600" href="{{ url('/') }}">Cari Tiket</a>
                <a class="hover:text-blue-600" href="{{ route('booking.lookup') }}">Cek Booking</a>
            </nav>
        </div>
    </header>
    <main class="max-w-6xl mx-auto px-4 py-8">
        @if (session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 mb-5">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 mb-5">
                <strong>Periksa data berikut:</strong>
                <ul class="list-disc pl-5 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
    <footer class="text-center text-xs text-slate-500 pb-10 px-4">Simulasi pengujian — bukan tiket kapal dan bukan pembayaran resmi.</footer>
</body>
</html>
