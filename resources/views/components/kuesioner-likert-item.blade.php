@props([
    'name',
    'no',
    'text'
])

<div class="p-3.5 md:p-4 rounded-2xl border border-slate-200/90 bg-slate-50/40 hover:bg-white hover:border-blue-200 hover:shadow-sm transition group">
    <!-- Teks Pertanyaan -->
    <div class="flex items-start gap-2.5 mb-3">
        <span class="flex-shrink-0 w-6 h-6 rounded-lg bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">
            {{ $no }}
        </span>
        <p class="text-xs md:text-sm font-medium text-slate-800 leading-snug">
            {{ $text }}
        </p>
    </div>

    <!-- Pilihan Skala Likert (1 - 5) -->
    <div>
        <div class="grid grid-cols-5 gap-1.5 md:gap-2">
            @php
                $likertOptions = [
                    1 => ['short' => 'STS', 'label' => 'Sangat Tidak Setuju', 'color' => 'peer-checked:bg-rose-50 peer-checked:border-rose-500 peer-checked:text-rose-700'],
                    2 => ['short' => 'TS',  'label' => 'Tidak Setuju',        'color' => 'peer-checked:bg-orange-50 peer-checked:border-orange-500 peer-checked:text-orange-700'],
                    3 => ['short' => 'N',   'label' => 'Netral',              'color' => 'peer-checked:bg-slate-100 peer-checked:border-slate-500 peer-checked:text-slate-800'],
                    4 => ['short' => 'S',   'label' => 'Setuju',              'color' => 'peer-checked:bg-blue-50 peer-checked:border-blue-500 peer-checked:text-blue-700'],
                    5 => ['short' => 'SS',  'label' => 'Sangat Setuju',       'color' => 'peer-checked:bg-emerald-50 peer-checked:border-emerald-500 peer-checked:text-emerald-700'],
                ];
            @endphp

            @foreach($likertOptions as $val => $opt)
            <label class="cursor-pointer text-center relative group/opt">
                <input type="radio" name="{{ $name }}" value="{{ $val }}" class="peer sr-only">
                <div class="py-2 md:py-2.5 px-1 rounded-xl border border-slate-200 bg-white hover:border-blue-300 {{ $opt['color'] }} transition shadow-xs">
                    <span class="block text-sm md:text-base font-black leading-tight">{{ $val }}</span>
                    <span class="block text-[10px] md:text-[11px] font-semibold text-slate-400 group-hover/opt:text-slate-600 peer-checked:text-current leading-tight mt-0.5">
                        {{ $opt['short'] }}
                    </span>
                </div>
            </label>
            @endforeach
        </div>
        <!-- Keterangan Ujung Skala -->
        <div class="flex justify-between items-center text-[10px] text-slate-400 mt-1.5 px-1 font-medium">
            <span>1 = Sangat Tidak Setuju</span>
            <span>5 = Sangat Setuju</span>
        </div>
    </div>
</div>
