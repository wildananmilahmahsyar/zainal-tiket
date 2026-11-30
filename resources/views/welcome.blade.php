<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Tiket</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Kalender dan pemilih jam (flatpickr) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css" />

    <style>
        /* Warna dot slider tetap sama */
        .swiper-pagination-bullet-active { background: white !important; }
        .swiper-pagination-bullet { background: rgba(255,255,255,0.5); }

        /* Hanya mengatur bagian Jadwal Masuk, tanpa mengubah layout halaman */
        .checkin-field { min-width: 0; }
        .checkin-field input,
        .checkin-field input.flatpickr-input,
        .checkin-field input.form-control {
            min-width: 0;
            flex: 1 1 0%;
            width: 100%;
            border: 0;
            background: transparent;
            outline: none;
            box-shadow: none;
        }
        .checkin-field input::placeholder { color: #9ca3af; }
        .checkin-field:focus-within { border-color: #3b82f6; }
        .flatpickr-calendar {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 18px 38px rgba(15, 23, 42, .18);
            font-family: inherit;
        }
        .flatpickr-day.selected,
        .flatpickr-day.selected:hover {
            background: #005691;
            border-color: #005691;
        }
    </style>
</head>

<body class="bg-gray-100">
    <nav class="bg-white py-4 px-6 shadow-sm sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center">
                <img src="{{ asset('image/zainal-logo.png') }}" alt="Zainal Ticket" class="h-8 md:h-10">
            </div>

            <div class="flex items-center space-x-4 md:space-x-8 text-sm font-semibold text-gray-600">
                <button type="button" onclick="openKuesionerModal()" class="hover:text-blue-600 transition cursor-pointer flex items-center space-x-1.5 focus:outline-none">
                    <i class="fa-regular fa-comment-dots text-sm text-blue-600"></i>
                    <span>Kuesioner</span>
                </button>
                <a href="{{ route('booking.lookup') }}" class="hover:text-blue-600 transition">Cek Booking</a>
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

                    <!-- LOGOUT -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-full hover:bg-red-600 transition">
                            Logout
                        </button>
                    </form>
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

    <div class="bg-[#005691] relative overflow-hidden">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide pt-12 pb-24 px-4">
                    <div class="max-w-3xl mx-auto text-center text-white">
                        <h2 class="text-xl md:text-2xl font-bold mb-4">
                            Pastikan Anda <span class="bg-red-600 px-1">mengisi data seluruh penumpang</span> dengan benar.
                        </h2>
                        <p class="text-xs md:text-sm opacity-90 mb-8">
                            Untuk kelancaran proses check-in di pelabuhan pastikan kesesuaian data pribadi.
                        </p>
                    </div>
                </div>

                <div class="swiper-slide pt-12 pb-24 px-4">
                    <div class="max-w-3xl mx-auto text-center text-white">
                        <h2 class="text-xl md:text-2xl font-bold mb-4">
                            Cari Tiket, <span class="text-yellow-400 font-extrabold italic">ZAINAL TICKET</span>
                        </h2>
                        <p class="text-xs md:text-sm opacity-90 mb-8">
                            Reservasi tiket kapal dengan Zainal tiket online jadi lebih mudah, cepat, dan aman.
                        </p>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination !bottom-16"></div>
        </div>
    </div>

    <div class="container mx-auto px-4 -mt-16 relative z-10 mb-20">
        <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8 border border-gray-100">
            <h2 class="text-lg font-bold text-blue-900">Cari Tiket Anda</h2>
            <p class="text-sm text-gray-500 mb-8">Atur Jadwal Kedatangan Anda di Pelabuhan</p>

            <form action="/search" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-y-8 gap-x-6">
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Pelabuhan Asal</label>
                        <div class="flex items-center border-b-2 border-gray-200 py-2 mt-1 focus-within:border-blue-500 transition">
                            <i class="fa-solid fa-ship text-gray-300 mr-3"></i>
                            <select name="origin" class="w-full outline-none bg-transparent text-gray-700" required>
                                <option value="">Pilih Asal</option>
                                @foreach($routes->pluck('departure_port')->unique() as $port)
                                    <option value="{{ $port }}">{{ $port }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Kelas Layanan</label>
                        <div class="flex items-center border-b-2 border-gray-200 py-2 mt-1 focus-within:border-blue-500 transition">
                            <i class="fa-solid fa-couch text-gray-300 mr-3"></i>
                            <select name="class" class="w-full outline-none bg-transparent text-gray-700">
                                <option value="">Pilih Layanan</option>
                                <option value="reguler">Reguler</option>
                                <option value="eksekutif">Eksekutif</option>
                            </select>
                        </div>
                    </div>

                    <!-- BAGIAN YANG DIPERBARUI: tetap satu kolom, tetap tanggal + jam berdampingan -->
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-wider" for="checkin-date">
                            Jadwal Masuk (Check In)
                        </label>
                        <div class="flex mt-1 gap-2">
                            <div class="flex items-center border-b-2 border-gray-200 py-2 mt-1 w-full focus-within:border-blue-500 transition">
                                <i class="fa-regular fa-calendar-days text-blue-500 mr-2" aria-hidden="true"></i>
                                <input
                                    id="checkin-date"
                                    type="date"
                                    name="date"
                                    value="{{ request('date', '') }}"
                                    class="w-full min-w-0 outline-none text-sm text-gray-700 bg-transparent cursor-pointer"
                                    placeholder="Pilih tanggal"
                                    aria-label="Pilih tanggal check-in"
                                >
                                <button id="open-checkin-date" type="button" class="ml-1 shrink-0 text-gray-400 hover:text-blue-600 transition" aria-label="Buka kalender tanggal check-in">
                                    <i class="fa-solid fa-chevron-down text-xs" aria-hidden="true"></i>
                                </button>
                            </div>

                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Pelabuhan Tujuan</label>
                        <div class="flex items-center border-b-2 border-gray-200 py-2 mt-1 focus-within:border-blue-500 transition">
                            <i class="fa-solid fa-anchor text-gray-300 mr-3"></i>
                            <select name="destination" class="w-full outline-none bg-transparent text-gray-700" required>
                                <option value="">Pilih Tujuan</option>
                                @foreach($routes->pluck('arrival_port')->unique() as $port)
                                    <option value="{{ $port }}">{{ $port }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Jenis Pengguna Jasa</label>
                        <div class="flex items-center border-b-2 border-gray-200 py-2 mt-1 focus-within:border-blue-500 transition">
                            <i class="fa-solid fa-car text-gray-300 mr-3"></i>
                            <select name="type" class="w-full outline-none bg-transparent text-gray-700">
                                <option value="">Berkendara atau tidak?</option>
                                <option value="pejalan">Pejalan Kaki</option>
                                <option value="kendaraan">Kendaraan</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Penumpang</label>
                        <div class="flex items-center border-b-2 border-gray-200 py-2 mt-1 focus-within:border-blue-500 transition">
                            <i class="fa-solid fa-users text-gray-300 mr-3"></i>
                            <input type="number" name="passengers" placeholder="Jumlah Penumpang" class="w-full outline-none bg-transparent text-gray-700">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end mt-10">
                    <button type="submit"
                        class="bg-yellow-400 hover:bg-orange-600 text-white font-bold px-10 py-3.5 rounded-full shadow-lg transition transform hover:scale-105 uppercase text-sm tracking-widest">
                        Cari Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bagian kosong di bawah form dipertahankan seperti aslinya -->
    <div class="container mx-auto px-4 -mt-16 relative z-10 mb-20">
        <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8 border border-gray-100"></div>
    </div>
    <div class="container mx-auto px-4 -mt-16 relative z-10 mb-20">
        <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8 border border-gray-100"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper('.mySwiper', {
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    </script>

    <!-- Flatpickr + bahasa Indonesia. Bila CDN gagal, input date/time bawaan browser masih bisa digunakan. -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/l10n/id.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dateInput = document.getElementById('checkin-date');
            const timeInput = document.getElementById('checkin-time');

            // Jika CDN tidak bisa diakses, gunakan picker bawaan browser.
            if (typeof flatpickr !== 'function') {
                document.getElementById('open-checkin-date')?.addEventListener('click', function () {
                    if (dateInput.showPicker) dateInput.showPicker(); else dateInput.focus();
                });
                document.getElementById('open-checkin-time')?.addEventListener('click', function () {
                    if (timeInput.showPicker) timeInput.showPicker(); else timeInput.focus();
                });
                return;
            }

            const pickerLocale = flatpickr.l10ns?.id || 'default';

            // Ubah tipe ke text hanya setelah plugin benar-benar tersedia.
            dateInput.type = 'text';
            

            const datePicker = flatpickr(dateInput, {
                locale: pickerLocale,
                dateFormat: 'Y-m-d', // Tetap dikirim ke /search sebagai date=YYYY-MM-DD
                altInput: true,
                altFormat: 'D, d M Y', // Ditampilkan dalam format yang lebih mudah dibaca
                altInputClass: 'w-full min-w-0 outline-none text-sm text-gray-700 bg-transparent cursor-pointer',
                minDate: 'today',
                allowInput: false,
                disableMobile: true,
                monthSelectorType: 'dropdown',
            });



            document.getElementById('open-checkin-date')?.addEventListener('click', function () {
                datePicker.open();
            });

        });
    </script>

    <!-- Modal Kuesioner & Pengaduan Pelanggan -->
    @include('components.kuesioner-modal')
</body>
</html>
