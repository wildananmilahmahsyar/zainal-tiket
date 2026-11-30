<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-3 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 focus:bg-blue-700 border border-transparent rounded-xl font-bold text-sm text-white tracking-wide shadow-md shadow-blue-600/25 hover:shadow-lg hover:shadow-blue-600/35 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed']) }}>
    {{ $slot }}
</button>
