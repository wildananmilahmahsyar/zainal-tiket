<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian Jadwal - Zainal Ticket</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50 min-h-screen flex flex-col font-sans">

    <!-- NAV BAR -->
    <nav class="bg-white py-4 px-6 shadow-sm sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center">
                <a href="/">
                    <img src="{{ asset('image/zainal-logo.png') }}" alt="Zainal Ticket" class="h-8 md:h-10">
                </a>
            </div>

            <div class="flex items-center space-x-4 md:space-x-8 text-sm font-semibold text-gray-600">
                <a href="/" class="hover:text-blue-600 transition">Beranda</a>
                <button type="button" onclick="openKuesionerModal()" class="hover:text-blue-600 transition cursor-pointer flex items-center space-x-1.5 focus:outline-none">
                    <i class="fa-regular fa-comment-dots text-sm text-blue-600"></i>
                    <span>Pengaduan</span>
                </button>
                <a href="{{ route('booking.lookup') }}"class="hover:text-blue-600 transition">Cek Booking</a>
                <a href="/admin" class="hover:text-blue-600 transition flex items-center space-x-1">
                    <i class="fa-solid fa-lock-open text-xs"></i>
                    <span>Panel Admin</span>
                </a>
            @auth
                <!-- Kalau SUDAH login -->
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center space-x-2 border border-gray-300 px-4 py-2 rounded-full hover:text-blue-600 transition">
                    <i class="fa-regular fa-user-circle text-lg"></i>
                    <span>Dashboard</span>
                </a>
            @else
                <!-- Kalau BELUM login -->
                <a href="{{ route('login') }}" 
                   class="flex items-center space-x-2 border border-gray-300 px-4 py-2 rounded-full hover:text-blue-600 transition">
                    <i class="fa-regular fa-user-circle text-lg"></i>
                    <span>Log In</span>
                </a>
            @endauth
            </div>
        </div>
    </nav>

    <!-- HERO HEADER -->
    <div class="bg-[#005691] text-white py-12 px-6">
        <div class="container mx-auto max-w-5xl">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold mb-2">Hasil Pencarian Tiket</h1>
                    <p class="text-blue-100 text-sm md:text-base flex items-center gap-2">
                        <i class="fa-solid fa-ship"></i>
                        <span>{{ $origin ?? 'Asal' }}</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                        <span>{{ $destination ?? 'Tujuan' }}</span>
                    </p>
                </div>
                @if($date)
                <div class="bg-[#00406c] px-4 py-2.5 rounded-xl border border-blue-400/20 text-sm inline-flex items-center gap-2 self-start md:self-auto">
                    <i class="fa-regular fa-calendar-days text-yellow-400"></i>
                    <span>{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- MAIN SECTION -->
    <main class="container mx-auto max-w-5xl px-4 py-10 flex-grow">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- SIDEBAR DETAILS -->
            <div class="w-full lg:w-1/3">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 sticky top-24">
                    <h3 class="font-bold text-gray-800 text-lg border-b pb-3 mb-4">Detail Perjalanan</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="bg-blue-50 text-[#005691] p-2.5 rounded-xl mt-1">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Pelabuhan Asal</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $origin ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="bg-orange-50 text-orange-600 p-2.5 rounded-xl mt-1">
                                <i class="fa-solid fa-anchor"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Pelabuhan Tujuan</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $destination ?? '-' }}</p>
                            </div>
                        </div>

                        @if($date)
                        <div class="flex items-start gap-3">
                            <div class="bg-green-50 text-green-600 p-2.5 rounded-xl mt-1">
                                <i class="fa-regular fa-calendar text-sm"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Tanggal Keberangkatan</p>
                                <p class="text-sm font-semibold text-gray-800">{{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="mt-8 border-t pt-5">
                        <a href="/" class="block text-center text-sm font-bold text-[#005691] hover:text-blue-800 transition py-2.5 border border-dashed border-gray-300 hover:border-[#005691] rounded-xl">
                            <i class="fa-solid fa-arrows-rotate mr-2"></i>Ubah Pencarian
                        </a>
                    </div>
                </div>
            </div>

            <!-- SEARCH RESULTS LIST -->
            <div class="w-full lg:w-2/3 space-y-6">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <span>Jadwal Tersedia</span>
                    <span class="bg-blue-100 text-[#005691] text-xs px-2.5 py-0.5 rounded-full font-extrabold">{{ $routes->count() }}</span>
                </h2>

                @if($routes->isEmpty())
                    <!-- EMPTY STATE -->
                    <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100 flex flex-col items-center">
                        <div class="bg-red-50 text-red-500 w-16 h-16 rounded-full flex items-center justify-center text-2xl mb-4">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-1">Jadwal Tidak Ditemukan</h3>
                        <p class="text-gray-400 text-sm max-w-sm mb-6">Maaf, tidak ada jadwal kapal yang tersedia untuk rute dan tanggal yang Anda pilih saat ini.</p>
                        <a href="/" class="bg-yellow-400 hover:bg-yellow-500 text-blue-900 font-bold px-6 py-2.5 rounded-full shadow-md transition transform hover:scale-105 text-sm">
                            Kembali ke Beranda
                        </a>
                    </div>
                @else
                    @foreach($routes as $schedule)
                        <!-- TICKET CARD -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:border-blue-300 hover:shadow-md transition overflow-hidden">
                            <div class="p-6">
                                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pb-4 border-b border-gray-100">
                                    <div class="flex items-center gap-3">
                                        <div class="bg-blue-50 text-[#005691] p-3 rounded-xl">
                                            <i class="fa-solid fa-ship text-xl"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-800 text-base">{{ $schedule->ship->name ?? 'Kapal Penyeberangan' }}</h4>
                                            <p class="text-xs text-gray-400">Kapasitas: {{ $schedule->ship->capacity ?? '-' }} penumpang</p>
                                        </div>
                                    </div>
                                    <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                        Reguler &amp; Eksekutif
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 py-6 items-center gap-6">
                                    <!-- TIMELINE -->
                                    <div class="col-span-2 flex items-center justify-between gap-4">
                                        <div class="text-left">
                                            <p class="text-2xl font-black text-gray-800">
                                                {{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }}
                                            </p>
                                            <p class="text-xs font-semibold text-gray-500 mt-0.5">
                                                {{ $schedule->route->departure_port ?? '-' }}
                                            </p>
                                            <p class="text-[10px] text-gray-400 mt-0.5">
                                                {{ \Carbon\Carbon::parse($schedule->departure_time)->translatedFormat('d M Y') }}
                                            </p>
                                        </div>

                                        <div class="flex-grow flex flex-col items-center relative px-2">
                                            <span class="text-[10px] text-gray-400 font-semibold mb-1">Rute Langsung</span>
                                            <div class="w-full flex items-center justify-center">
                                                <div class="w-2 h-2 rounded-full bg-blue-400"></div>
                                                <div class="h-0.5 flex-grow border-t-2 border-dashed border-gray-200"></div>
                                                <i class="fa-solid fa-circle-chevron-right text-blue-500 mx-1"></i>
                                                <div class="h-0.5 flex-grow border-t-2 border-dashed border-gray-200"></div>
                                                <div class="w-2 h-2 rounded-full bg-orange-400"></div>
                                            </div>
                                            <span class="text-[10px] text-blue-600 font-bold mt-1">Keberangkatan</span>
                                        </div>

                                        <div class="text-right">
                                            <p class="text-2xl font-black text-gray-800">
                                                --:--
                                            </p>
                                            <p class="text-xs font-semibold text-gray-500 mt-0.5">
                                                {{ $schedule->route->arrival_port ?? '-' }}
                                            </p>
                                            <p class="text-[10px] text-gray-400 mt-0.5">Tiba di Tujuan</p>
                                        </div>
                                    </div>

                                    <!-- PRICE & ACTION -->
                                    <div class="border-t md:border-t-0 md:border-l border-gray-100 pt-4 md:pt-0 md:pl-6 text-right flex flex-row md:flex-col justify-between items-center md:items-end gap-2">
                                        <div class="text-left md:text-right">
                                            <p class="text-xs text-gray-400 font-semibold">Mulai dari</p>
                                            <p class="text-xl font-extrabold text-orange-600">
                                                Rp {{ number_format($schedule->price_adult, 0, ',', '.') }}
                                            </p>
                                            <p class="text-[10px] text-gray-400 mt-0.5">Bayi: Rp {{ number_format($schedule->price_baby, 0, ',', '.') }}</p>
                                        </div>
                                        <a href="{{ route('booking.demo.detail', [
                                                'schedule' => $schedule->id,
                                                'class' => request('class', 'reguler'),
                                                'type' => request('type', 'pejalan'),
                                                'passengers' => request('passengers', 1),
                                            ]) }}"
                                            class="bg-yellow-400 hover:bg-yellow-500 text-blue-900 font-bold px-6 py-3 rounded-full shadow-md transition">
                                                PESAN TIKET
                                        </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-[#00406c] text-white py-8 px-6 text-center mt-auto border-t border-blue-500/20">
        <div class="container mx-auto">
            <p class="text-sm opacity-75">&copy; {{ date('Y') }} Zainal Ticket. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <!-- Modal Kuesioner & Pengaduan Pelanggan -->
    @include('components.kuesioner-modal')

</body>
</html>