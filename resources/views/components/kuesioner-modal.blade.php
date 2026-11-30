<!-- MODAL KUESIONER & PENGADUAN AGEN ZAINAL GROUP -->
<div id="kuesionerModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop Blur & Dark Overlay -->
    <div id="kuesionerBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300 opacity-0" onclick="closeKuesionerModal()"></div>

    <div class="flex min-h-screen items-center justify-center p-3 sm:p-4 md:p-6 text-center">
        <!-- Modal Card Container -->
        <div id="kuesionerContent" class="relative w-full max-w-2xl transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all duration-300 scale-95 opacity-0 border border-slate-100">
            
            <!-- Modal Header -->
            <div class="relative bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 px-6 py-5 text-white">
                <button type="button" onclick="closeKuesionerModal()" class="absolute top-4 right-4 text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-full p-2 transition focus:outline-none" aria-label="Tutup">
                    <i class="fa-solid fa-xmark text-lg leading-none"></i>
                </button>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center text-yellow-300 shadow-inner">
                        <i class="fa-solid fa-clipboard-check text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg md:text-xl font-bold tracking-tight text-white flex items-center gap-2">
                            Kuesioner Pelanggan
                        </h3>
                        <p class="text-xs md:text-sm text-blue-100">
                            Bantu Agen Zainal Group meningkatkan kualitas layanan tiket kapal laut
                        </p>
                    </div>
                </div>

                <!-- Step Progress Bar & Indicators -->
                <div id="wizardHeaderProgress" class="mt-5 pt-3 border-t border-white/15">
                    <div class="flex items-center justify-between text-xs font-semibold text-blue-100 mb-1.5">
                        <span id="stepTitle">Langkah 1: Identitas Responden</span>
                        <span id="stepBadge" class="bg-yellow-400 text-blue-950 px-2 py-0.5 rounded-full font-bold text-[11px]">1 / 5</span>
                    </div>
                    <div class="w-full bg-blue-950/40 rounded-full h-2 overflow-hidden">
                        <div id="progressBar" class="bg-gradient-to-r from-yellow-400 to-amber-300 h-2 rounded-full transition-all duration-500" style="width: 20%"></div>
                    </div>
                </div>
            </div>

            <!-- Form Body -->
            <form id="kuesionerForm" class="p-6 md:p-8 space-y-6 max-h-[75vh] overflow-y-auto">
                @csrf

                <!-- Error Notice Container -->
                <div id="validationNotice" class="hidden rounded-xl bg-red-50 border border-red-200 p-3.5 text-xs md:text-sm text-red-700 flex items-start space-x-2.5">
                    <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5 text-base"></i>
                    <span id="validationNoticeText">Harap lengkapi semua data pada tahap ini sebelum melanjutkan.</span>
                </div>

                <!-- ================= TAHAP 1: IDENTITAS RESPONDEN ================= -->
                <div class="wizard-step" id="step1">
                    <div class="mb-5 pb-3 border-b border-slate-100">
                        <h4 class="text-base font-bold text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-user-circle text-blue-600"></i> Profil & Identitas Responden
                        </h4>
                        <p class="text-xs text-slate-500 mt-0.5">Mohon lengkapi profil singkat Anda sebagai pengguna jasa transportasi laut.</p>
                    </div>

                    <div class="space-y-4">
                        <!-- Nama Lengkap -->
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fa-solid fa-user"></i>
                                </span>
                                <input type="text" name="nama" id="input_nama" placeholder="Masukkan nama lengkap Anda" required
                                    class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition bg-slate-50/50 hover:bg-white focus:bg-white text-slate-800">
                            </div>
                        </div>

                        <!-- Usia -->
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Kategori Usia <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                @foreach(['<20' => '< 20 Tahun', '20-25' => '20 - 25 Tahun', '26-30' => '26 - 30 Tahun', '>30' => '> 30 Tahun'] as $val => $label)
                                <label class="cursor-pointer">
                                    <input type="radio" name="usia" value="{{ $val }}" class="peer sr-only">
                                    <div class="p-2.5 text-center text-xs font-semibold rounded-xl border border-slate-200 text-slate-700 bg-white hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 peer-checked:shadow-sm transition">
                                        {{ $label }}
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-2 gap-3">
                                @foreach(['Laki-laki' => 'fa-mars', 'Perempuan' => 'fa-venus'] as $gender => $icon)
                                <label class="cursor-pointer">
                                    <input type="radio" name="jenis_kelamin" value="{{ $gender }}" class="peer sr-only">
                                    <div class="p-3 text-center text-xs font-semibold rounded-xl border border-slate-200 text-slate-700 bg-white hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 peer-checked:shadow-sm transition flex items-center justify-center gap-2">
                                        <i class="fa-solid {{ $icon }}"></i>
                                        <span>{{ $gender }}</span>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Frekuensi Penggunaan Transportasi Laut -->
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Frekuensi Menggunakan Transportasi Laut <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                @foreach(['Sangat Jarang', 'Jarang', 'Cukup Sering', 'Sering', 'Sangat Sering'] as $freq)
                                <label class="cursor-pointer">
                                    <input type="radio" name="frekuensi_transportasi_laut" value="{{ $freq }}" class="peer sr-only">
                                    <div class="p-2.5 text-center text-xs font-semibold rounded-xl border border-slate-200 text-slate-700 bg-white hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 peer-checked:shadow-sm transition">
                                        {{ $freq }}
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Pernah Menggunakan Web Agen Zainal Group -->
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Pernah Menggunakan Website Agen Zainal Group? <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="pernah_menggunakan_web" value="Ya" class="peer sr-only">
                                    <div class="p-3 text-center text-xs font-semibold rounded-xl border border-slate-200 text-slate-700 bg-white hover:border-blue-300 peer-checked:border-emerald-600 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 peer-checked:shadow-sm transition flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-circle-check text-emerald-500"></i>
                                        <span>Ya, Sudah Pernah</span>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="pernah_menggunakan_web" value="Tidak" class="peer sr-only">
                                    <div class="p-3 text-center text-xs font-semibold rounded-xl border border-slate-200 text-slate-700 bg-white hover:border-blue-300 peer-checked:border-amber-600 peer-checked:bg-amber-50 peer-checked:text-amber-800 peer-checked:shadow-sm transition flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-circle-info text-amber-500"></i>
                                        <span>Belum Pernah (Pertama Kali)</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= TAHAP 2: AWARENESS (4 PERTANYAAN) ================= -->
                <div class="wizard-step hidden" id="step2">
                    <div class="mb-4 pb-2 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h4 class="text-base font-bold text-slate-800 flex items-center gap-2">
                                <i class="fa-solid fa-bullhorn text-blue-600"></i> Tahap Awareness (Kesadaran)
                            </h4>
                            <p class="text-xs text-slate-500">Seberapa jauh Anda mengenal layanan tiket online Agen Zainal Group.</p>
                        </div>
                        <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded-lg">4 Pertanyaan</span>
                    </div>

                    <div class="space-y-4">
                        <!-- Q1 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'a1',
                            'no' => 1,
                            'text' => 'Saya mengetahui website Agen Zainal Group sebagai platform resmi pemesanan tiket kapal laut.'
                        ])
                        <!-- Q2 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'a2',
                            'no' => 2,
                            'text' => 'Informasi mengenai website Agen Zainal Group mudah ditemukan dan diakses melalui internet / media sosial.'
                        ])
                        <!-- Q3 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'a3',
                            'no' => 3,
                            'text' => 'Tampilan visual dan informasi awal di halaman website Agen Zainal Group menarik perhatian saya sejak pertama kali melihatnya.'
                        ])
                        <!-- Q4 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'a4',
                            'no' => 4,
                            'text' => 'Saya mengetahui bahwa website Agen Zainal Group dapat digunakan untuk memperoleh informasi mengenai pemesanan tiket kapal laut.'
                        ])
                    </div>
                </div>

                <!-- ================= TAHAP 3: INTEREST (4 PERTANYAAN) ================= -->
                <div class="wizard-step hidden" id="step3">
                    <div class="mb-4 pb-2 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h4 class="text-base font-bold text-slate-800 flex items-center gap-2">
                                <i class="fa-solid fa-heart text-pink-500"></i> Tahap Interest (Ketertarikan)
                            </h4>
                            <p class="text-xs text-slate-500">Ketertarikan Anda terhadap fitur dan kemudahan website tiket ini.</p>
                        </div>
                        <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded-lg">4 Pertanyaan</span>
                    </div>

                    <div class="space-y-4">
                        <!-- Q1 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'i1',
                            'no' => 1,
                            'text' => 'Rute pelabuhan, jadwal keberangkatan, dan nama kapal yang disajikan di website sangat jelas dan informatif.'
                        ])
                        <!-- Q2 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'i2',
                            'no' => 2,
                            'text' => 'Saya tertarik memanfaatkan kemudahan reservasi tiket secara daring (online) melalui website Agen Zainal Group.'
                        ])
                        <!-- Q3 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'i3',
                            'no' => 3,
                            'text' => 'Fitur pencarian jadwal tiket kapal di website Agen Zainal Group praktis dan mudah dipahami.'
                        ])
                        <!-- Q4 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'i4',
                            'no' => 4,
                            'text' => 'Pemesanan tiket melalui website ini dirasakan lebih menghemat waktu dibanding membeli tiket fisik di pelabuhan.'
                        ])
                    </div>
                </div>

                <!-- ================= TAHAP 4: CONSIDERATION (4 PERTANYAAN) ================= -->
                <div class="wizard-step hidden" id="step4">
                    <div class="mb-4 pb-2 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h4 class="text-base font-bold text-slate-800 flex items-center gap-2">
                                <i class="fa-solid fa-scale-balanced text-indigo-600"></i> Tahap Consideration (Pertimbangan)
                            </h4>
                            <p class="text-xs text-slate-500">Pertimbangan dan kepercayaan Anda memilih website Agen Zainal Group.</p>
                        </div>
                        <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded-lg">4 Pertanyaan</span>
                    </div>

                    <div class="space-y-4">
                        <!-- Q1 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'c1',
                            'no' => 1,
                            'text' => 'Website Agen Zainal Group memberikan rasa aman dan terpercaya dalam proses transaksi pemesanan tiket.'
                        ])
                        <!-- Q2 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'c2',
                            'no' => 2,
                            'text' => 'Pilihan kelas layanan (Reguler/Eksekutif) dan kategori kendaraan yang tersedia sudah lengkap sesuai kebutuhan saya.'
                        ])
                        <!-- Q3 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'c3',
                            'no' => 3,
                            'text' => 'Informasi tarif dan transparansi harga tiket yang tertera di website sangat jelas tanpa biaya tersembunyi.'
                        ])
                        <!-- Q4 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'c4',
                            'no' => 4,
                            'text' => 'Kecepatan akses dan responsivitas website Agen Zainal Group membuat saya nyaman saat memilih jadwal tiket.'
                        ])
</div>
                </div>

                <!-- ================= TAHAP 5: CONVERSION & PENGADUAN (4 PERTANYAAN + SARAN) ================= -->
                <div class="wizard-step hidden" id="step5">
                    <div class="mb-4 pb-2 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h4 class="text-base font-bold text-slate-800 flex items-center gap-2">
                                <i class="fa-solid fa-trophy text-amber-500"></i> Tahap Conversion & Evaluasi
                            </h4>
                            <p class="text-xs text-slate-500">Keputusan penggunaan dan loyalitas Anda terhadap layanan kami.</p>
                        </div>
                        <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded-lg">4 Pertanyaan</span>
                    </div>

                    <div class="space-y-4">
                        <!-- Q1 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'v1',
                            'no' => 1,
                            'text' => 'Proses pengisian data penumpang hingga pemesanan tiket di website Agen Zainal Group sangat mudah dan cepat.'
                        ])
                        <!-- Q2 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'v2',
                            'no' => 2,
                            'text' => 'Sistem pemesanan dan penerbitan bukti tiket atau kode booking berfungsi dengan baik dan dapat diandalkan.'
                        ])
                        <!-- Q3 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'v3',
                            'no' => 3,
                            'text' => 'Saya berencana untuk kembali menggunakan website Agen Zainal Group untuk perjalanan kapal berikutnya.'
                        ])
                        <!-- Q4 -->
                        @include('components.kuesioner-likert-item', [
                            'name' => 'v4',
                            'no' => 4,
                            'text' => 'Saya bersedia merekomendasikan website pemesanan tiket Agen Zainal Group kepada keluarga, rekan, atau teman.'
                        ])
<!-- Pengaduan & Saran Terbuka -->
                        <div class="pt-4 border-t border-slate-100">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5 flex items-center gap-2">
                                <i class="fa-solid fa-comment-dots text-blue-600"></i>
                                <span>Pengaduan, Keluhan, atau Saran Anda (Opsional)</span>
                            </label>
                            <textarea name="saran_masukan" id="input_saran_masukan" rows="3"
                                placeholder="Tuliskan kendala yang Anda alami saat menggunakan website, atau saran perbaikan untuk Agen Zainal Group..."
                                class="w-full p-3 text-sm rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition bg-slate-50/50 hover:bg-white focus:bg-white text-slate-800"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Action Footer Buttons -->
                <div class="pt-5 border-t border-slate-100 flex items-center justify-between">
                    <button type="button" id="btnPrev" onclick="navigateKuesionerStep(-1)" class="hidden px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs md:text-sm hover:bg-slate-100 transition flex items-center gap-2">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Sebelumnya</span>
                    </button>
                    <div class="ml-auto flex items-center space-x-3">
                        <button type="button" onclick="closeKuesionerModal()" class="px-4 py-2.5 rounded-xl text-slate-500 font-semibold text-xs md:text-sm hover:text-slate-700 transition">
                            Batal
                        </button>
                        <button type="button" id="btnNext" onclick="navigateKuesionerStep(1)" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs md:text-sm shadow-md hover:shadow-lg transition flex items-center gap-2">
                            <span>Lanjutkan</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                        <button type="submit" id="btnSubmit" class="hidden px-7 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs md:text-sm shadow-md hover:shadow-lg transition flex items-center gap-2">
                            <span id="btnSubmitText">Kirim Jawaban</span>
                            <i id="btnSubmitSpinner" class="fa-solid fa-spinner fa-spin hidden"></i>
                        </button>
                    </div>
                </div>
            </form>

            <!-- ================= STATE SUKSES ================= -->
            <div id="kuesionerSuccessState" class="hidden p-8 text-center space-y-5">
                <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto text-3xl shadow-inner">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Terima Kasih Banyak!</h3>
                    <p class="text-sm text-slate-600 mt-2 max-w-md mx-auto leading-relaxed">
                        Data kuesioner dan masukan Anda telah berhasil kami simpan. Evaluasi Anda sangat berharga bagi peningkatan mutu layanan <span class="font-bold text-blue-900">Agen Zainal Group</span>.
                    </p>
                </div>
                <div class="pt-4">
                    <button type="button" onclick="closeKuesionerModal()" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-md transition">
                        Selesai & Tutup
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- SCRIPT WIZARD & AJAX MODAL -->
<script>
    let currentKuesionerStep = 1;
    const totalKuesionerSteps = 5;

    const stepTitles = {
        1: 'Langkah 1: Identitas Responden',
        2: 'Langkah 2: Tahap Awareness (4 Pertanyaan)',
        3: 'Langkah 3: Tahap Interest (4 Pertanyaan)',
        4: 'Langkah 4: Tahap Consideration (4 Pertanyaan)',
        5: 'Langkah 5: Tahap Conversion & Masukan (4 Pertanyaan)',
    };

    function openKuesionerModal() {
        const modal = document.getElementById('kuesionerModal');
        const backdrop = document.getElementById('kuesionerBackdrop');
        const content = document.getElementById('kuesionerContent');
        const successState = document.getElementById('kuesionerSuccessState');
        const form = document.getElementById('kuesionerForm');
        const headerProgress = document.getElementById('wizardHeaderProgress');

        // Reset display
        if (successState) successState.classList.add('hidden');
        if (form) form.classList.remove('hidden');
        if (headerProgress) headerProgress.classList.remove('hidden');

        currentKuesionerStep = 1;
        updateKuesionerStepDisplay();

        modal.classList.remove('hidden');
        setTimeout(() => {
            backdrop.classList.remove('opacity-0');
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);

        document.body.classList.add('overflow-hidden');
    }

    function closeKuesionerModal() {
        const modal = document.getElementById('kuesionerModal');
        const backdrop = document.getElementById('kuesionerBackdrop');
        const content = document.getElementById('kuesionerContent');

        backdrop.classList.add('opacity-0');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }, 300);
    }

    function navigateKuesionerStep(direction) {
        if (direction === 1) {
            // Validasi step saat ini
            if (!validateCurrentStep(currentKuesionerStep)) {
                return;
            }
        }

        hideValidationNotice();

        currentKuesionerStep += direction;
        if (currentKuesionerStep < 1) currentKuesionerStep = 1;
        if (currentKuesionerStep > totalKuesionerSteps) currentKuesionerStep = totalKuesionerSteps;

        updateKuesionerStepDisplay();

        // Scroll form body to top
        const form = document.getElementById('kuesionerForm');
        if (form) form.scrollTop = 0;
    }

    function updateKuesionerStepDisplay() {
        // Toggle steps
        for (let i = 1; i <= totalKuesionerSteps; i++) {
            const stepEl = document.getElementById(`step${i}`);
            if (stepEl) {
                if (i === currentKuesionerStep) {
                    stepEl.classList.remove('hidden');
                } else {
                    stepEl.classList.add('hidden');
                }
            }
        }

        // Update step titles & progress
        const titleEl = document.getElementById('stepTitle');
        const badgeEl = document.getElementById('stepBadge');
        const progressBar = document.getElementById('progressBar');

        if (titleEl) titleEl.innerText = stepTitles[currentKuesionerStep] || '';
        if (badgeEl) badgeEl.innerText = `${currentKuesionerStep} / ${totalKuesionerSteps}`;
        if (progressBar) {
            const pct = (currentKuesionerStep / totalKuesionerSteps) * 100;
            progressBar.style.width = `${pct}%`;
        }

        // Navigation buttons
        const btnPrev = document.getElementById('btnPrev');
        const btnNext = document.getElementById('btnNext');
        const btnSubmit = document.getElementById('btnSubmit');

        if (btnPrev) {
            if (currentKuesionerStep === 1) {
                btnPrev.classList.add('hidden');
            } else {
                btnPrev.classList.remove('hidden');
            }
        }

        if (currentKuesionerStep === totalKuesionerSteps) {
            if (btnNext) btnNext.classList.add('hidden');
            if (btnSubmit) btnSubmit.classList.remove('hidden');
        } else {
            if (btnNext) btnNext.classList.remove('hidden');
            if (btnSubmit) btnSubmit.classList.add('hidden');
        }
    }

    function showValidationNotice(msg) {
        const box = document.getElementById('validationNotice');
        const text = document.getElementById('validationNoticeText');
        if (box && text) {
            text.innerText = msg;
            box.classList.remove('hidden');
            box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    function hideValidationNotice() {
        const box = document.getElementById('validationNotice');
        if (box) box.classList.add('hidden');
    }

    function validateCurrentStep(step) {
        const form = document.getElementById('kuesionerForm');
        if (!form) return true;

        if (step === 1) {
            const nama = form.querySelector('[name="nama"]').value.trim();
            if (!nama) {
                showValidationNotice('Mohon isi Nama Lengkap Anda.');
                return false;
            }
            if (!form.querySelector('[name="usia"]:checked')) {
                showValidationNotice('Mohon pilih kategori Usia Anda.');
                return false;
            }
            if (!form.querySelector('[name="jenis_kelamin"]:checked')) {
                showValidationNotice('Mohon pilih Jenis Kelamin Anda.');
                return false;
            }
            if (!form.querySelector('[name="frekuensi_transportasi_laut"]:checked')) {
                showValidationNotice('Mohon tentukan Frekuensi Penggunaan Transportasi Laut.');
                return false;
            }
            if (!form.querySelector('[name="pernah_menggunakan_web"]:checked')) {
                showValidationNotice('Mohon jawab apakah Anda pernah menggunakan website ini.');
                return false;
            }
        } else if (step === 2) {
            const fields = ['a1', 'a2', 'a3', 'a4'];
            for (const f of fields) {
                if (!form.querySelector(`[name="${f}"]:checked`)) {
                    showValidationNotice('Mohon berikan penilaian untuk semua pertanyaan pada Tahap Awareness.');
                    return false;
                }
            }
        } else if (step === 3) {
            const fields = ['i1', 'i2', 'i3', 'i4'];
            for (const f of fields) {
                if (!form.querySelector(`[name="${f}"]:checked`)) {
                    showValidationNotice('Mohon berikan penilaian untuk semua pertanyaan pada Tahap Interest.');
                    return false;
                }
            }
        } else if (step === 4) {
            const fields = ['c1', 'c2', 'c3', 'c4'];
            for (const f of fields) {
                if (!form.querySelector(`[name="${f}"]:checked`)) {
                    showValidationNotice('Mohon berikan penilaian untuk semua pertanyaan pada Tahap Consideration.');
                    return false;
                }
            }
        } else if (step === 5) {
            const fields = ['v1', 'v2', 'v3', 'v4'];
            for (const f of fields) {
                if (!form.querySelector(`[name="${f}"]:checked`)) {
                    showValidationNotice('Mohon berikan penilaian untuk semua pertanyaan pada Tahap Conversion.');
                    return false;
                }
            }
        }

        return true;
    }

    // Handle Form AJAX Submission
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('kuesionerForm');
        if (!form) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            if (!validateCurrentStep(5)) {
                return;
            }

            const btnSubmit = document.getElementById('btnSubmit');
            const btnSubmitText = document.getElementById('btnSubmitText');
            const btnSubmitSpinner = document.getElementById('btnSubmitSpinner');

            btnSubmit.disabled = true;
            btnSubmitSpinner.classList.remove('hidden');
            btnSubmitText.innerText = 'Mengirimkan...';

            const formData = new FormData(form);

            try {
                const response = await fetch('/survei-pengaduan', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // Reset and show success screen
                    form.reset();
                    form.classList.add('hidden');
                    document.getElementById('wizardHeaderProgress').classList.add('hidden');
                    document.getElementById('kuesionerSuccessState').classList.remove('hidden');
                } else {
                    let errMsg = data.message || 'Terjadi kesalahan saat menyimpan data kuesioner.';
                    if (data.errors) {
                        const firstKey = Object.keys(data.errors)[0];
                        errMsg = data.errors[firstKey][0];
                    }
                    showValidationNotice(errMsg);
                }
            } catch (err) {
                console.error(err);
                showValidationNotice('Koneksi bermasalah. Pastikan perangkat Anda terhubung ke internet.');
            } finally {
                btnSubmit.disabled = false;
                btnSubmitSpinner.classList.add('hidden');
                btnSubmitText.innerText = 'Kirim Jawaban';
            }
        });

        // Close on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const modal = document.getElementById('kuesionerModal');
                if (modal && !modal.classList.contains('hidden')) {
                    closeKuesionerModal();
                }
            }
        });
    });
</script>
