<x-guest-layout>
    <div class="min-h-screen flex flex-col lg:flex-row w-full bg-white">
        
        <!-- ================= SISI KIRI: VISUAL GRADASI BIRU LAUT ELEGAN (TEMA KAPAL) ================= -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-gradient-to-br from-slate-950 via-blue-950 to-blue-900 text-white flex-col justify-between p-10 xl:p-14 overflow-hidden min-h-screen">
            
            <!-- Ambient Glowing Lighting Circles -->
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-1/2 -right-32 w-96 h-96 bg-sky-400/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-32 left-1/3 w-80 h-80 bg-indigo-600/20 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Wave Lines SVG Background Decor -->
            <div class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(#38bdf8_1px,transparent_1px)] [background-size:24px_24px]"></div>
            
            <!-- Header Atas Sisi Kiri: Badge Resmi -->
            <div class="relative z-10 flex items-center justify-between">
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs font-semibold text-blue-100 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <i class="fa-solid fa-ship text-sky-300"></i>
                    <span>Agen Zainal Group • Pelayaran Laut Resmi</span>
                </div>

                <a href="/" class="text-xs text-white/70 hover:text-white transition flex items-center gap-1.5 font-medium">
                    <span>Beranda</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
                </a>
            </div>

            <!-- Konten Utama Sisi Kiri: Hero Kapal Laut & Keunggulan Layanan -->
            <div class="relative z-10 my-auto py-8 space-y-7">
                <!-- Icon Emblem Kapal Laut -->
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-blue-600 to-sky-400 flex items-center justify-center text-white text-3xl shadow-xl shadow-blue-500/30 border border-white/20">
                    <i class="fa-solid fa-ferry"></i>
                </div>

                <!-- Tagline Besar -->
                <div class="space-y-3">
                    <h1 class="text-3xl xl:text-4xl font-extrabold tracking-tight text-white leading-tight">
                        Jelajahi Lautan Nusantara dengan Kecepatan & Kenyamanan.
                    </h1>
                    <p class="text-sm xl:text-base text-blue-100/80 leading-relaxed max-w-lg">
                        Platform digital pemesanan tiket kapal laut Agen Zainal Group. Dapatkan jadwal real-time keberangkatan, harga transparan, dan reservasi instan tanpa perlu antre di dermaga.
                    </p>
                </div>

                <!-- 3 Kartu Keunggulan Layanan (Nautical Feature Pills) -->
                <div class="space-y-3 pt-2 max-w-lg">
                    <!-- Keunggulan 1 -->
                    <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/5 backdrop-blur-md border border-white/10 hover:bg-white/10 transition">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-sky-300 flex items-center justify-center text-lg shrink-0 border border-blue-400/20">
                            <i class="fa-solid fa-compass"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs sm:text-sm text-white">Jadwal & Rute Pelabuhan Terlengkap</h4>
                            <p class="text-[11px] text-blue-200/70">Terkoneksi langsung dengan seluruh dermaga dan jadwal kapal resmi.</p>
                        </div>
                    </div>

                    <!-- Keunggulan 2 -->
                    <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/5 backdrop-blur-md border border-white/10 hover:bg-white/10 transition">
                        <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-300 flex items-center justify-center text-lg shrink-0 border border-sky-400/20">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs sm:text-sm text-white">E-Tiket & Boarding Cepat Tanpa Antre</h4>
                            <p class="text-[11px] text-blue-200/70">Terbitkan kode booking digital dan scan langsung di gerbang kapal.</p>
                        </div>
                    </div>

                    <!-- Keunggulan 3 -->
                    <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/5 backdrop-blur-md border border-white/10 hover:bg-white/10 transition">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center text-lg shrink-0 border border-emerald-400/20">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs sm:text-sm text-white">Transaksi Aman & Terverifikasi</h4>
                            <p class="text-[11px] text-blue-200/70">Keamanan data penumpang terjamin dengan standar enkripsi tinggi.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Sisi Kiri: Testimoni & Info Kepercayaan -->
            <div class="relative z-10 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-blue-200/80">
                <div class="flex items-center space-x-2">
                    <div class="flex text-amber-400 text-xs">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <span class="font-semibold text-white">Rating Kepuasan 4.9/5.0</span>
                </div>
                <span>Armada Resmi Laut</span>
            </div>

            <!-- Decorative Wave Graphic at Bottom Edge -->
            <div class="absolute bottom-0 left-0 right-0 h-16 pointer-events-none opacity-20">
                <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-full h-full fill-white">
                    <path d="M0,0 C150,90 350,-40 500,50 C650,140 900,10 1200,40 L1200,120 L0,120 Z"></path>
                </svg>
            </div>
        </div>

        <!-- ================= SISI KANAN: FORM LOGIN MINIMALIS (PUTIH BERSIH & BIRU LAUT) ================= -->
        <div class="w-full lg:w-1/2 flex flex-col justify-between p-6 sm:p-10 lg:p-14 xl:p-16 bg-white min-h-screen">
            
            <!-- Top Bar: Tombol Kembali ke Beranda -->
            <div class="flex items-center justify-between pb-4">
                <a href="/" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-blue-600 transition group py-1.5 px-3 rounded-xl hover:bg-slate-50">
                    <i class="fa-solid fa-arrow-left text-xs transition-transform group-hover:-translate-x-1"></i>
                    <span>Kembali ke Beranda</span>
                </a>

                <div class="lg:hidden">
                    <img src="{{ asset('image/zainal-logo.png') }}" alt="Zainal Web" class="h-8 w-auto">
                </div>
            </div>

            <!-- Form Container Tengah -->
            <div class="w-full max-w-md mx-auto my-auto space-y-6">
                
                <!-- Brand Header & Logo -->
                <div class="text-left space-y-2">
                    <div class="hidden lg:block mb-4">
                        <a href="/" class="inline-block focus:outline-none">
                            <img src="{{ asset('image/zainal-logo.png') }}" alt="Zainal Web" class="h-11 w-auto object-contain">
                        </a>
                    </div>
                    
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Selamat Datang
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        Silakan masukkan email dan kata sandi Anda untuk mengakses akun tiket kapal laut.
                    </p>
                </div>

                <!-- Session Status Notice -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <!-- Form Login -->
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <!-- Input Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i class="fa-regular fa-envelope text-blue-600"></i>
                            <span>Alamat Email</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-regular fa-envelope text-sm"></i>
                            </span>
                            <x-text-input id="email" 
                                class="block w-full pl-10 pr-4 py-2.5" 
                                type="email" 
                                name="email" 
                                :value="old('email')" 
                                required 
                                autofocus 
                                autocomplete="username" 
                                placeholder="contoh@domain.com" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <!-- Input Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                                <i class="fa-solid fa-lock text-blue-600"></i>
                                <span>Kata Sandi</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline transition" href="{{ route('password.request') }}">
                                    Lupa Kata Sandi?
                                </a>
                            @endif
                        </div>

                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </span>
                            <x-text-input id="password" 
                                class="block w-full pl-10 pr-10 py-2.5"
                                type="password"
                                name="password"
                                required 
                                autocomplete="current-password" 
                                placeholder="••••••••" />
                            <button type="button" 
                                onclick="togglePasswordVisibility('password', 'passwordToggleIcon')" 
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-blue-600 transition focus:outline-none"
                                aria-label="Lihat Kata Sandi">
                                <i id="passwordToggleIcon" class="fa-regular fa-eye text-sm"></i>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <!-- Remember Me Checkbox -->
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                            <input id="remember_me" 
                                type="checkbox" 
                                class="w-4 h-4 rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500 focus:ring-2 focus:ring-offset-1 cursor-pointer transition" 
                                name="remember">
                            <span class="ms-2 text-xs font-medium text-slate-600">Ingat sesi saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Tombol Masuk Utama (Biru Laut Premium) -->
                    <div class="pt-2">
                        <x-primary-button class="w-full py-3">
                            <span>Masuk Sekarang</span>
                            <i class="fa-solid fa-arrow-right ms-2 text-xs"></i>
                        </x-primary-button>
                    </div>
                </form>

                <!-- Divider / Pemisah -->
                <div class="relative py-2">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-slate-200"></div>
                    </div>
                    <div class="relative flex justify-center text-xs">
                        <span class="bg-white px-3 text-slate-400 font-medium">atau</span>
                    </div>
                </div>

                <!-- Opsi Registrasi Akun Baru -->
                @if (Route::has('register'))
                    <div>
                        <a href="{{ route('register') }}" 
                            class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-200 hover:border-blue-300 text-slate-700 hover:text-blue-700 bg-slate-50/60 hover:bg-blue-50/50 font-bold text-xs md:text-sm transition-all duration-200 gap-2">
                            <i class="fa-solid fa-user-plus text-blue-600 text-xs"></i>
                            <span>Daftar Akun Pengguna Baru</span>
                        </a>
                    </div>
                @endif

                <!-- Link Cepat ke Admin Login -->
                <div class="text-center pt-2">
                    <span class="text-xs text-slate-500">Anda administrator sistem?</span>
                    <a href="/admin/login" class="text-xs font-bold text-blue-600 hover:text-blue-700 hover:underline ms-1">
                        Masuk ke Admin Panel
                    </a>
                </div>
            </div>

            <!-- Bottom Footer: Hak Cipta & Info -->
            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-400 gap-2">
                <span>&copy; {{ date('Y') }} PT Agen Zainal Group. Seluruh hak cipta dilindungi.</span>
                <div class="flex items-center space-x-3">
                    <a href="/" class="hover:text-blue-600 transition">Beranda</a>
                    <span>•</span>
                    <a href="/#rute-populer" class="hover:text-blue-600 transition">Rute Kapal</a>
                </div>
            </div>

        </div>

    </div>

    <!-- Script Toggle Show / Hide Password -->
    <script>
        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</x-guest-layout>
