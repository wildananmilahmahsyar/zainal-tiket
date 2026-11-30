<x-guest-layout>
    <div class="min-h-screen flex flex-col lg:flex-row w-full bg-white">
        
        <!-- SISI KIRI: VISUAL GRADASI BIRU LAUT ELEGAN (TEMA KAPAL) -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-gradient-to-br from-slate-950 via-blue-950 to-blue-900 text-white flex-col justify-between p-10 xl:p-14 overflow-hidden min-h-screen">
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-1/2 -right-32 w-96 h-96 bg-sky-400/15 rounded-full blur-3xl pointer-events-none"></div>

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

            <div class="relative z-10 my-auto py-8 space-y-6">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-blue-600 to-sky-400 flex items-center justify-center text-white text-3xl shadow-xl shadow-blue-500/30 border border-white/20">
                    <i class="fa-solid fa-user-plus"></i>
                </div>

                <div class="space-y-3">
                    <h1 class="text-3xl xl:text-4xl font-extrabold tracking-tight text-white leading-tight">
                        Bergabung & Nikmati Kemudahan Pesan Tiket Kapal.
                    </h1>
                    <p class="text-sm xl:text-base text-blue-100/80 leading-relaxed max-w-lg">
                        Daftarkan akun Anda dalam hitungan detik untuk kemudahan menyimpan data penumpang, riwayat perjalanan, dan akses e-tiket cepat.
                    </p>
                </div>

                <div class="space-y-3 pt-2 max-w-lg">
                    <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/5 backdrop-blur-md border border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-sky-300 flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs sm:text-sm text-white">Reservasi Cepat & Simpan Data</h4>
                            <p class="text-[11px] text-blue-200/70">Data Anda tersimpan aman untuk pemesanan tiket berikutnya.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/5 backdrop-blur-md border border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid fa-ticket"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs sm:text-sm text-white">Kelola Riwayat E-Tiket</h4>
                            <p class="text-[11px] text-blue-200/70">Cetak ulang bukti booking dan tiket kapan saja secara mandiri.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-blue-200/80">
                <span>&copy; {{ date('Y') }} Agen Zainal Group</span>
                <span>Armada Resmi Laut</span>
            </div>
        </div>

        <!-- SISI KANAN: FORM REGISTER MINIMALIS -->
        <div class="w-full lg:w-1/2 flex flex-col justify-between p-6 sm:p-10 lg:p-14 xl:p-16 bg-white min-h-screen">
            <div class="flex items-center justify-between pb-4">
                <a href="/" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-blue-600 transition group py-1.5 px-3 rounded-xl hover:bg-slate-50">
                    <i class="fa-solid fa-arrow-left text-xs transition-transform group-hover:-translate-x-1"></i>
                    <span>Kembali ke Beranda</span>
                </a>
                <div class="lg:hidden">
                    <img src="{{ asset('image/zainal-logo.png') }}" alt="Zainal Web" class="h-8 w-auto">
                </div>
            </div>

            <div class="w-full max-w-md mx-auto my-auto space-y-6">
                <div class="text-left space-y-2">
                    <div class="hidden lg:block mb-4">
                        <a href="/" class="inline-block">
                            <img src="{{ asset('image/zainal-logo.png') }}" alt="Zainal Web" class="h-11 w-auto object-contain">
                        </a>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Daftar Akun Baru
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        Lengkapi identitas singkat Anda untuk mulai memesan tiket kapal laut.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i class="fa-regular fa-user text-blue-600"></i>
                            <span>Nama Lengkap</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-regular fa-user text-sm"></i>
                            </span>
                            <x-text-input id="name" class="block w-full pl-10 pr-4 py-2.5" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama Lengkap Anda" />
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i class="fa-regular fa-envelope text-blue-600"></i>
                            <span>Alamat Email</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-regular fa-envelope text-sm"></i>
                            </span>
                            <x-text-input id="email" class="block w-full pl-10 pr-4 py-2.5" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-lock text-blue-600"></i>
                            <span>Kata Sandi</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </span>
                            <x-text-input id="password" class="block w-full pl-10 pr-4 py-2.5" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <!-- Konfirmasi Password -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-lock-open text-blue-600"></i>
                            <span>Ulangi Kata Sandi</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-lock-open text-sm"></i>
                            </span>
                            <x-text-input id="password_confirmation" class="block w-full pl-10 pr-4 py-2.5" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi Anda" />
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                    </div>

                    <!-- Tombol Register (Biru Laut) -->
                    <div class="pt-2">
                        <x-primary-button class="w-full py-3">
                            <span>Daftar Akun Baru</span>
                            <i class="fa-solid fa-arrow-right ms-2 text-xs"></i>
                        </x-primary-button>
                    </div>
                </form>

                <div class="text-center pt-3 text-xs text-slate-500">
                    <span>Sudah memiliki akun?</span>
                    <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-700 hover:underline ms-1">
                        Masuk di Sini
                    </a>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                <span>&copy; {{ date('Y') }} PT Agen Zainal Group.</span>
                <a href="/" class="hover:text-blue-600 transition">Beranda Utama</a>
            </div>
        </div>
    </div>
</x-guest-layout>
