<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Cetak Tiket Uji {{ $booking->booking_code }}</title>
    <style>
        body {font-family:Arial,sans-serif; color:#1e293b; margin:32px auto; max-width:760px; font-size:14px;}
        .sheet {border:2px solid #134e72; border-radius:12px; padding:28px;}
        h1 {margin-bottom:2px;color:#075985;} .muted {color:#64748b;} .code {font-size:20px;letter-spacing:1px;word-break:break-all;}
        .grid {display:grid;grid-template-columns:1fr 1fr;gap:16px;margin:24px 0;} .row {padding:12px 0;border-bottom:1px solid #e2e8f0;}
        button {padding:11px 20px;background:#0284c7;color:white;border:0;border-radius:9px;cursor:pointer;font-weight:bold;}
        @media print {body {margin:0;max-width:none;} .noprint {display:none;} @page {size:A4;margin:16mm;}}
    </style>
</head>
<body>
<div class="noprint" style="margin-bottom:20px"><button type="button" onclick="window.print()">Cetak / Simpan PDF</button></div>
<section class="sheet">
    <h1>ZainalTicket — TIKET SIMULASI</h1>
    <p class="muted">BUKAN BUKTI PERJALANAN ATAU PEMBAYARAN RESMI</p>
    <div class="grid">
        <div><div class="muted">Kode Booking</div><strong class="code">{{ $booking->booking_code }}</strong></div>
        <div><div class="muted">Status</div><strong>LUNAS (SIMULASI)</strong></div>
    </div>
    <div class="row"><strong>Kapal:</strong> {{ $schedule->ship?->name }}</div>
    <div class="row"><strong>Asal → Tujuan:</strong> {{ $schedule->route?->departure_port }} → {{ $schedule->route?->arrival_port }}</div>
    <div class="row"><strong>Keberangkatan:</strong> {{ \Carbon\Carbon::parse($schedule->getRawOriginal('departure_time'), 'Asia/Makassar')->format('d M Y, H:i') }} WITA</div>
    <div class="row"><strong>Kelas:</strong> {{ ucfirst($booking->ticket_class ?? 'Reguler') }}</div>
    <div class="row"><strong>Jumlah penumpang:</strong> {{ $booking->passenger_count }}</div>
    <div class="row"><strong>Nama penumpang:</strong> {{ implode(', ', $names) }}</div>
    @if($vehicleCategoryName)<div class="row"><strong>Kendaraan:</strong> {{ $vehicleCategoryName }} / {{ $booking->license_plate }}</div>@endif
    <div class="row"><strong>Nominal:</strong> Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</div>
    <p class="muted" style="margin-top:30px">Dokumen ini dibuat untuk menguji alur booking lokal. Tidak valid untuk check-in pelabuhan.</p>
</section>
</body>
</html>
