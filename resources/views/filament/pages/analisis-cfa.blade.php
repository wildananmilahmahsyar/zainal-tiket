<x-filament-panels::page>
    <style>
        .cfa-dashboard {
            --cfa-bg: #ffffff;
            --cfa-bg-soft: #f5f8fd;
            --cfa-text: #12284a;
            --cfa-muted: #64748b;
            --cfa-border: #e3e9f1;
            --cfa-danger-bg: #fff1f3;
            --cfa-danger-text: #b42345;
            --cfa-shadow: 0 3px 14px rgba(15, 33, 63, .035);
            color: var(--cfa-text);
            width: 100%;
            font-size: 14px;
        }
        .dark .cfa-dashboard {
            --cfa-bg: #18181b;
            --cfa-bg-soft: #24252c;
            --cfa-text: #f4f5f8;
            --cfa-muted: #b0b8c7;
            --cfa-border: #343943;
            --cfa-danger-bg: #3b2028;
            --cfa-danger-text: #fca5b4;
            --cfa-shadow: none;
        }
        .cfa-dashboard * { box-sizing: border-box; }
        .cfa-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; flex-wrap: wrap; margin-bottom: 22px; }
        .cfa-title { font-weight: 800; font-size: clamp(19px, 2vw, 25px); letter-spacing: -.5px; line-height: 1.25; }
        .cfa-subtitle { margin-top: 6px; color: var(--cfa-muted); font-size: 14px; }
        .cfa-filters { display: flex; flex-wrap: wrap; gap: 9px; align-items: end; justify-content: flex-end; }
        .cfa-filter-field { display: flex; flex-direction: column; gap: 5px; }
        .cfa-filter-field label { font-size: 11px; color: var(--cfa-muted); font-weight: 700; }
        .cfa-filter-field input, .cfa-filter-field select {
            background: var(--cfa-bg); color: var(--cfa-text); border: 1px solid var(--cfa-border);
            padding: 8px 10px; border-radius: 9px; min-height: 39px; font-size: 12px;
        }
        .cfa-reset { min-height: 39px; border-radius: 9px; padding: 8px 13px; background: #2563eb; color: white; font-size: 12px; font-weight: 700; cursor: pointer; }
        .cfa-reset:hover { background: #1d4ed8; }
        .cfa-meta { display: flex; flex-wrap: wrap; gap: 8px; margin: -5px 0 16px; align-items: center; }
        .cfa-chip { color: var(--cfa-muted); background: var(--cfa-bg-soft); border: 1px solid var(--cfa-border); padding: 5px 10px; border-radius: 7px; font-size: 11px; }
        .cfa-warning { background: var(--cfa-danger-bg); color: var(--cfa-danger-text); border: 1px solid #df8190; border-radius: 10px; padding: 12px 15px; margin-bottom: 16px; }
        .cfa-grid-five { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 12px; margin-bottom: 14px; }
        .cfa-card { background: var(--cfa-bg); border: 1px solid var(--cfa-border); border-radius: 13px; box-shadow: var(--cfa-shadow); padding: 17px; min-width: 0; }
        .cfa-stat-top { display: flex; align-items: center; gap: 12px; min-height: 26px; }
        .cfa-stat-icon { display: grid; place-items: center; flex: none; width: 38px; height: 38px; border-radius: 11px; background: var(--icon-bg); color: var(--icon-color); }
        .cfa-stat-icon svg { width: 23px; height: 23px; }
        /* Warna statis agar pemeriksa CSS VS Code tidak membaca ekspresi Blade di style="..." */
        .cfa-stat-icon-total { --icon-bg: #dbeafe; --icon-color: #2563eb; }
        .cfa-stat-icon-awareness { --icon-bg: #dbeafe; --icon-color: #2563eb; }
        .cfa-stat-icon-interest { --icon-bg: #ffe4e6; --icon-color: #e85c78; }
        .cfa-stat-icon-consideration { --icon-bg: #d1fae5; --icon-color: #16a085; }
        .cfa-stat-icon-conversion { --icon-bg: #eee6ff; --icon-color: #8855d9; }
        .cfa-stat-name { font-size: 12px; font-weight: 650; line-height: 1.4; }
        .cfa-stat-value { font-size: clamp(24px, 2.5vw, 31px); font-weight: 800; line-height: 1.2; margin: 8px 0 4px 49px; font-variant-numeric: tabular-nums; }
        .cfa-stat-extra { font-size: 12px; color: var(--cfa-muted); margin-left: 49px; }
        .cfa-panel { background: var(--cfa-bg); border: 1px solid var(--cfa-border); box-shadow: var(--cfa-shadow); border-radius: 13px; padding: 19px 20px; min-width: 0; }
        .cfa-panel h2 { font-size: 15px; font-weight: 750; line-height: 1.4; margin: 0; }
        .cfa-panel .cfa-panel-description { color: var(--cfa-muted); font-size: 12px; margin: 4px 0 14px; }
        .cfa-table-wrap { overflow-x: auto; }
        .cfa-table { border-collapse: separate; border-spacing: 0; width: 100%; font-size: 12px; }
        .cfa-table th, .cfa-table td { text-align: center; padding: 13px 12px; border-bottom: 1px solid var(--cfa-border); border-right: 1px solid var(--cfa-border); }
        .cfa-table th:first-child, .cfa-table td:first-child { text-align: left; border-left: 1px solid var(--cfa-border); }
        .cfa-table thead th { background: var(--cfa-bg-soft); border-top: 1px solid var(--cfa-border); color: var(--cfa-text); font-weight: 750; }
        .cfa-table thead th:first-child { border-radius: 8px 0 0 0; }
        .cfa-table thead th:last-child { border-radius: 0 8px 0 0; }
        .cfa-table tbody tr:last-child td:first-child { border-radius: 0 0 0 8px; }
        .cfa-table tbody tr:last-child td:last-child { border-radius: 0 0 8px 0; }
        .cfa-table tbody tr:hover td { background: var(--cfa-bg-soft); }
        .cfa-stage-label { display: inline-flex; align-items: center; gap: 10px; font-weight: 650; white-space: nowrap; }
        .cfa-dot { display: inline-block; width: 13px; height: 13px; border-radius: 50%; flex: none; }
        .cfa-dot-awareness { background-color: #2563eb; }
        .cfa-dot-interest { background-color: #38a5ee; }
        .cfa-dot-consideration { background-color: #43b581; }
        .cfa-dot-conversion { background-color: #f5aa25; }
        .cfa-rate { font-weight: 750; font-variant-numeric: tabular-nums; }
        .cfa-drop { color: #e07025; }
        .cfa-bottleneck { margin-top: 12px; display: flex; gap: 12px; background: var(--cfa-danger-bg); border: 1px solid #f1cbd1; color: var(--cfa-danger-text); border-radius: 9px; padding: 14px; }
        .cfa-bottleneck-icon { flex: none; width: 24px; height: 24px; border-radius: 50%; background: #f75b75; color: white; display: grid; place-items: center; font-weight: 800; }
        .cfa-bottleneck-title { font-weight: 750; margin-bottom: 5px; }
        .cfa-bottleneck-description { font-size: 12px; line-height: 1.5; color: var(--cfa-muted); }
        .cfa-bottom { display: grid; grid-template-columns: 1.15fr .90fr 1.1fr; gap: 13px; margin-top: 14px; }
        .cfa-chart { width: 100%; height: auto; display: block; }
        .cfa-chart .cfa-gridline { stroke: var(--cfa-border); stroke-width: 1; }
        .cfa-chart .cfa-axis-text { fill: var(--cfa-muted); font-size: 13px; }
        .cfa-chart .cfa-value-label { fill: var(--cfa-text); font-size: 15px; font-weight: 700; }
        .cfa-score-table { width: 100%; margin-top: 12px; border-collapse: collapse; font-size: 12px; }
        .cfa-score-table th, .cfa-score-table td { padding: 11px 10px; border-bottom: 1px solid var(--cfa-border); }
        .cfa-score-table th { background: var(--cfa-bg-soft); font-weight: 750; text-align: left; }
        .cfa-score-table td:last-child, .cfa-score-table th:last-child { text-align: right; font-variant-numeric: tabular-nums; }
        .cfa-score-table td:last-child { font-weight: 750; }
        .cfa-summary-list { margin-top: 13px; list-style: none; display: grid; gap: 14px; padding: 0; }
        .cfa-summary-item { display: flex; gap: 11px; align-items: flex-start; color: var(--cfa-muted); font-size: 12px; line-height: 1.6; }
        .cfa-summary-num { flex: none; display: grid; place-items: center; width: 23px; height: 23px; border-radius: 50%; color: #fff; background: #2563eb; font-size: 12px; font-weight: 750; }
        .cfa-footnote { font-size: 11px; line-height: 1.5; color: var(--cfa-muted); margin: 14px 2px 0; }
        @media (max-width: 1150px) { .cfa-grid-five { grid-template-columns: repeat(3, minmax(0,1fr)); } .cfa-bottom { grid-template-columns: repeat(2, minmax(0, 1fr)); } .cfa-bottom .cfa-panel:last-child { grid-column: 1 / -1; } }
        @media (max-width: 660px) { .cfa-header { gap: 12px; } .cfa-filters { justify-content: flex-start; } .cfa-grid-five { grid-template-columns: repeat(2, minmax(0,1fr)); gap: 9px; } .cfa-stat-value, .cfa-stat-extra { margin-left: 0; } .cfa-stat-top { flex-wrap: wrap; } .cfa-bottom { grid-template-columns: 1fr; } .cfa-bottom .cfa-panel:last-child { grid-column: auto; } .cfa-panel { padding: 15px 13px; } .cfa-stat-name { font-size: 11px; } }
    </style>

    <div class="cfa-dashboard">
        {{-- HEADER / FILTER TANGGAL REAL-TIME --}}
        <header class="cfa-header">
            <div>
                <h1 class="cfa-title">Hasil Analisis Conversion Funnel</h1>
                <p class="cfa-subtitle">Evaluasi Perilaku Pengguna Website Pemesanan Tiket Kapal Laut</p>
            </div>

            <div class="cfa-filters">
                <div class="cfa-filter-field">
                    <label for="cfa-date-from">Tanggal mulai</label>
                    <input id="cfa-date-from" type="date" wire:model.live.change="dateFrom">
                </div>
                <div class="cfa-filter-field">
                    <label for="cfa-date-to">Tanggal akhir</label>
                    <input id="cfa-date-to" type="date" wire:model.live.change="dateTo">
                </div>
                <div class="cfa-filter-field">
                    <label for="cfa-threshold">Ambang skor</label>
                    <select id="cfa-threshold" wire:model.live.change="threshold">
                        <option value="2.50">2,50</option>
                        <option value="3.00">3,00</option>
                        <option value="3.50">3,50</option>
                        <option value="4.00">4,00</option>
                    </select>
                </div>
                <button type="button" class="cfa-reset" wire:click="resetDateRange">Semua tanggal</button>
            </div>
        </header>

        <div class="cfa-meta">
            <span class="cfa-chip">Periode: {{ $datePeriod }}</span>
            <span class="cfa-chip">Sumber: Database survei (data nyata)</span>
            <span class="cfa-chip">Metode: Funnel berjenjang; Awareness = seluruh responden valid</span>
            <span class="cfa-chip">Skor ≥ {{ number_format($cfa['threshold'], 2, ',', '.') }} pada tahap Interest–Conversion</span>
            <span wire:loading class="cfa-chip">Memperbarui analisis…</span>
        </div>

        @if ($invalidPeriod)
            <div class="cfa-warning" role="alert">Tanggal mulai lebih besar daripada tanggal akhir. Perbaiki rentang tanggal agar hasil analisis ditampilkan.</div>
        @endif
        @if ($cfa['invalid_count'] > 0)
            <div class="cfa-warning" role="status">
                {{ $cfa['invalid_count'] }} respons belum lengkap atau memiliki nilai di luar skala 1–5, sehingga tidak dihitung sebagai responden valid. Data lama yang belum memiliki jawaban a4 juga termasuk di sini.
            </div>
        @endif

        {{-- 5 KARTU STATISTIK --}}
        <section class="cfa-grid-five" aria-label="Statistik utama">
            <div class="cfa-card">
                <div class="cfa-stat-top">
                    <span class="cfa-stat-icon cfa-stat-icon-total"><x-heroicon-o-user-group /></span>
                    <span class="cfa-stat-name">Total Responden Valid</span>
                </div>
                <div class="cfa-stat-value">{{ number_format($cfa['total_valid'], 0, ',', '.') }}</div>
                <div class="cfa-stat-extra">dari {{ number_format($cfa['total_semua'], 0, ',', '.') }} respons</div>
            </div>
            @foreach (['awareness' => ['Mencapai Awareness', 'eye'], 'interest' => ['Mencapai Interest', 'heart'], 'consideration' => ['Mencapai Consideration', 'document'], 'conversion' => ['Mencapai Conversion', 'cart']] as $key => $stat)
                <div class="cfa-card">
                    <div class="cfa-stat-top">
                        <span class="cfa-stat-icon cfa-stat-icon-{{ $key }}">
                            @switch($stat[1])
                                @case('eye') <x-heroicon-o-eye /> @break
                                @case('heart') <x-heroicon-o-heart /> @break
                                @case('document') <x-heroicon-o-document-text /> @break
                                @case('cart') <x-heroicon-o-shopping-cart /> @break
                            @endswitch
                        </span>
                        <span class="cfa-stat-name">{{ $stat[0] }}</span>
                    </div>
                    <div class="cfa-stat-value">{{ number_format($cfa['counts'][$key], 0, ',', '.') }}</div>
                    <div class="cfa-stat-extra">({{ str_replace('.', ',', rtrim(rtrim(number_format($cfa['percentages'][$key], 1, '.', ''), '0'), '.')) }}%) dari Awareness</div>
                </div>
            @endforeach
        </section>

        {{-- TANPA DIAGRAM CORONG: LANGSUNG TABEL CONVERSION & DROP-OFF --}}
        <section class="cfa-panel">
            <h2>Conversion Rate dan Drop-off Rate</h2>
            <p class="cfa-panel-description">Persentase responden yang memenuhi ambang skor untuk berpindah ke tahap berikutnya.</p>
            <div class="cfa-table-wrap">
                <table class="cfa-table">
                    <thead>
                        <tr>
                            <th scope="col">Tahap</th>
                            <th scope="col">Jumlah Responden</th>
                            <th scope="col">Conversion Rate<br><small>(dari tahap sebelumnya)</small></th>
                            <th scope="col">Drop-off Rate<br><small>(dari tahap sebelumnya)</small></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cfa['table_rows'] as $row)
                            <tr>
                                <td><span class="cfa-stage-label"><i class="cfa-dot cfa-dot-{{ $row['key'] }}"></i>{{ $row['stage'] }}</span></td>
                                <td class="cfa-rate">{{ number_format($row['count'], 0, ',', '.') }}</td>
                                <td class="cfa-rate">{{ $row['cr'] }}</td>
                                <td class="cfa-rate cfa-drop">{{ $row['dr'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="cfa-bottleneck" role="status">
                <span class="cfa-bottleneck-icon">!</span>
                <div>
                    <div class="cfa-bottleneck-title">Tahap dengan Drop-off Tertinggi: {{ $cfa['bottleneck']['title'] }}</div>
                    <div class="cfa-bottleneck-description">{{ $cfa['bottleneck']['desc'] }}</div>
                </div>
            </div>
        </section>

        <div class="cfa-bottom">
            {{-- GRAFIK BATANG SVG: Sumber nilainya langsung dari $cfa; tanpa library JS --}}
            <section class="cfa-panel">
                <h2>Grafik Tahapan</h2>
                <p class="cfa-panel-description">Jumlah responden pada setiap tahap</p>
                @php
                    $chartMax = max(5, (int) (ceil(max($cfa['counts']) / 5) * 5));
                    $chartItems = [
                        ['label' => 'Awareness', 'count' => $cfa['counts']['awareness'], 'color' => '#2563eb'],
                        ['label' => 'Interest', 'count' => $cfa['counts']['interest'], 'color' => '#38a5ee'],
                        ['label' => 'Consideration', 'count' => $cfa['counts']['consideration'], 'color' => '#43b581'],
                        ['label' => 'Conversion', 'count' => $cfa['counts']['conversion'], 'color' => '#f5aa25'],
                    ];
                @endphp
                <svg class="cfa-chart" viewBox="0 0 630 288" role="img" aria-label="Grafik batang jumlah responden Awareness, Interest, Consideration, dan Conversion">
                    @for ($t = 0; $t <= 4; $t++)
                        @php $gy = 227 - ($t * 47); @endphp
                        <line class="cfa-gridline" x1="48" y1="{{ $gy }}" x2="613" y2="{{ $gy }}" />
                        <text class="cfa-axis-text" x="38" y="{{ $gy + 5 }}" text-anchor="end">{{ number_format($chartMax * $t / 4, 1, ',', '.') }}</text>
                    @endfor
                    @foreach ($chartItems as $index => $item)
                        @php
                            $barHeight = 188 * $item['count'] / $chartMax;
                            $barX = 98 + $index * 140;
                            $barY = 227 - $barHeight;
                        @endphp
                        <rect x="{{ $barX }}" y="{{ $barY }}" width="70" height="{{ $barHeight }}" rx="5" fill="{{ $item['color'] }}" />
                        <text class="cfa-value-label" x="{{ $barX + 35 }}" y="{{ max(16, $barY - 9) }}" text-anchor="middle">{{ $item['count'] }}</text>
                        <text class="cfa-axis-text" x="{{ $barX + 35 }}" y="254" text-anchor="middle">{{ $item['label'] }}</text>
                    @endforeach
                </svg>
            </section>

            <section class="cfa-panel">
                <h2>Rata-rata Skor Tiap Tahap</h2>
                <p class="cfa-panel-description">Rata-rata 4 butir per tahap, skala 1–5</p>
                <table class="cfa-score-table">
                    <thead><tr><th>Tahap</th><th>Skor Rata-rata</th></tr></thead>
                    <tbody>
                        @foreach ($cfa['table_rows'] as $row)
                            <tr>
                                <td><span class="cfa-stage-label"><i class="cfa-dot cfa-dot-{{ $row['key'] }}"></i>{{ $row['stage'] }}</span></td>
                                <td>{{ $cfa['average_scores'][$row['key']] === null ? '—' : number_format($cfa['average_scores'][$row['key']], 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>

            <section class="cfa-panel">
                <h2>💡 Ringkasan Analisis</h2>
                <p class="cfa-panel-description">Temuan otomatis sesuai hasil pemilihan periode</p>
                <ol class="cfa-summary-list">
                    @foreach ($cfa['summary'] as $index => $finding)
                        <li class="cfa-summary-item"><span class="cfa-summary-num">{{ $index + 1 }}</span><span>{{ $finding }}</span></li>
                    @endforeach
                </ol>
            </section>
        </div>

        <p class="cfa-footnote">
            <strong>Catatan metodologis:</strong> Tahap Awareness menggunakan seluruh respons valid; tahap berikutnya dihitung berjenjang menggunakan ambang rata-rata skor Likert yang dipilih.
            Skor Conversion mengukur persepsi/intensi responden, <strong>bukan</strong> bukti transaksi dari tabel <code>bookings</code>.
            Respons dengan satu atau lebih jawaban hilang dari 16 butir dikeluarkan dari analisis.
        </p>
    </div>
</x-filament-panels::page>
