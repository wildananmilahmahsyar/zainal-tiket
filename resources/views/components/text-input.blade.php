@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-xl border-slate-200 bg-slate-50/60 text-slate-800 placeholder-slate-400 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:bg-white hover:bg-white shadow-sm transition-all duration-200 outline-none disabled:bg-slate-100 disabled:text-slate-400']) }}>
