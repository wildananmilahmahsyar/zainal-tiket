@extends('booking-demo.layout')
@section('title', 'Detail Tiket & Penumpang')
@section('content')
<div class="mb-6">
    <p class="text-sm font-semibold text-blue-600">Langkah 1 dari 3 · Data penumpang</p>
    <h1 class="text-3xl font-extrabold mt-1">Detail Tiket & Data Diri</h1>
    <p class="text-slate-500 mt-1">Isi nama seluruh penumpang, lalu periksa pesanan sebelum memilih pembayaran.</p>
</div>
<div class="grid lg:grid-cols-[minmax(0,1.6fr)_minmax(300px,1fr)] gap-6 items-start">
    <form id="detailForm" class="card space-y-5" method="POST" action="{{ route('booking.demo.detail.save', $schedule) }}">
        @csrf
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="label" for="ticket_class">Kelas layanan</label>
                <select class="field" id="ticket_class" name="ticket_class" required>
                    <option value="reguler" @selected(old('ticket_class', $initialClass) === 'reguler')>Reguler — Rp {{ number_format((float) $schedule->price_adult, 0, ',', '.') }} / orang</option>
                    @if ($schedule->offersExecutive())
                        <option value="eksekutif" @selected(old('ticket_class', $initialClass) === 'eksekutif')>Eksekutif — Rp {{ number_format((float) $schedule->price_executive_adult, 0, ',', '.') }} / orang</option>
                    @endif
                </select>
            </div>
            <div>
                <label class="label" for="passenger_count">Jumlah penumpang</label>
                <input class="field" id="passenger_count" type="number" name="passenger_count" min="1" max="10" required value="{{ old('passenger_count', $initialCount) }}">
            </div>
        </div>
        <div>
            <label class="label" for="customer_phone">Nomor HP pemesan</label>
            <input class="field" id="customer_phone" type="tel" name="customer_phone" required placeholder="08xxxxxxxxxx" value="{{ old('customer_phone', $draft['customer_phone'] ?? '') }}">
        </div>
        <fieldset class="space-y-3">
            <legend class="font-bold text-slate-700 mb-2">Nama penumpang (sesuai identitas)</legend>
            <div id="passengerNames" class="space-y-3"></div>
        </fieldset>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="label" for="travel_type">Jenis pengguna jasa</label>
                <select class="field" name="travel_type" id="travel_type" required>
                    <option value="pejalan" @selected(old('travel_type', $initialType) === 'pejalan')>Pejalan kaki</option>
                    @if($schedule->ship?->supports_vehicles)
                        <option value="kendaraan" @selected(old('travel_type', $initialType) === 'kendaraan')>Membawa kendaraan</option>
                    @endif
                </select>
            </div>
            <div id="vehicleBox" class="space-y-3 sm:col-span-2 hidden">
                <div>
                    <label class="label" for="vehicle_category_id">Kategori kendaraan</label>
                    <select class="field" name="vehicle_category_id" id="vehicle_category_id">
                        <option value="">Pilih jenis kendaraan</option>
                        @foreach($schedule->vehiclePrices as $price)
                            @continue(preg_match('/pejalan|jalan kaki/i', $price->vehicleCategory?->name ?? ''))
                            <option value="{{ $price->vehicle_category_id }}" @selected((string) old('vehicle_category_id', $draft['vehicle_category_id'] ?? '') === (string) $price->vehicle_category_id)>
                                {{ $price->vehicleCategory?->name ?? 'Kategori #' . $price->vehicle_category_id }} — Rp {{ number_format((float) $price->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label" for="license_plate">Nomor polisi kendaraan</label>
                    <input class="field" name="license_plate" id="license_plate" value="{{ old('license_plate', $draft['license_plate'] ?? '') }}" placeholder="DD 1234 AB">
                </div>
            </div>
        </div>
        <div class="border-t border-slate-100 pt-5 flex justify-end">
            <button type="button" id="openConfirm" class="btn btn-yellow">Lanjut ke Pembayaran →</button>
        </div>
    </form>
    <aside class="card space-y-3 lg:sticky lg:top-5">
        <p class="uppercase text-xs font-bold text-sky-700">Ringkasan Jadwal</p>
        <h2 class="text-xl font-bold">{{ $schedule->ship?->name }}</h2>
        <p class="text-sm text-slate-600">{{ $schedule->route?->departure_port }} → {{ $schedule->route?->arrival_port }}</p>
        <p class="font-semibold">{{ \Carbon\Carbon::parse($schedule->getRawOriginal('departure_time'), 'Asia/Makassar')->format('d M Y, H:i') }} WITA</p>
        <p class="border-t pt-3 text-sm text-slate-500">Tarif dihitung ulang oleh server saat pemesanan dibuat. Biaya kendaraan ditambahkan bila dipilih.</p>
    </aside>
</div>
<dialog id="confirmDialog" class="rounded-2xl p-0 max-w-md w-[92%] backdrop:bg-slate-900/70 shadow-2xl">
    <div class="p-6 space-y-3">
        <h3 class="text-xl font-bold">Yakin dengan data pesanan?</h3>
        <p class="text-slate-600 text-sm">Pastikan nama penumpang, kelas, dan jadwal sudah benar. Setelah lanjut, pilih metode pembayaran simulasi.</p>
        <div class="flex justify-end gap-3 pt-3">
            <button type="button" id="cancelConfirm" class="btn border">Periksa lagi</button>
            <button type="button" id="submitConfirmed" class="btn btn-primary">Ya, lanjut</button>
        </div>
    </div>
</dialog>
<script>
    const form = document.getElementById('detailForm');
    const count = document.getElementById('passenger_count');
    const namesBox = document.getElementById('passengerNames');
    const savedNames = @json(old('passenger_names', $draft['passenger_names'] ?? []));
    const travelType = document.getElementById('travel_type');
    const vehicleBox = document.getElementById('vehicleBox');
    const category = document.getElementById('vehicle_category_id');
    const plate = document.getElementById('license_plate');
    function renderNames() {
        const previous = [...namesBox.querySelectorAll('input')].map(x => x.value);
        const amount = Math.max(1, Math.min(10, Number(count.value) || 1));
        namesBox.replaceChildren();
        for (let i = 0; i < amount; i++) {
            const wrap = document.createElement('div');
            const label = document.createElement('label');
            label.className = 'label';
            label.textContent = 'Penumpang ' + (i + 1);
            const input = document.createElement('input');
            input.type = 'text'; input.name = 'passenger_names[]'; input.required = true;
            input.maxLength = 255; input.className = 'field';
            input.placeholder = 'Nama lengkap sesuai identitas';
            input.value = previous[i] ?? savedNames[i] ?? '';
            wrap.append(label, input); namesBox.append(wrap);
        }
    }
    function toggleVehicle() {
        const active = travelType.value === 'kendaraan';
        vehicleBox.classList.toggle('hidden', !active);
        category.required = active; plate.required = active;
    }
    count.addEventListener('change', renderNames);
    travelType.addEventListener('change', toggleVehicle);
    renderNames(); toggleVehicle();
    const dialog = document.getElementById('confirmDialog');
    document.getElementById('openConfirm').addEventListener('click', () => {
        if (form.reportValidity()) dialog.showModal();
    });
    document.getElementById('cancelConfirm').addEventListener('click', () => dialog.close());
    document.getElementById('submitConfirmed').addEventListener('click', () => form.requestSubmit());
</script>
@endsection
