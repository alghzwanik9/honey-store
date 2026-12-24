<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 bg-rose-600 border border-transparent rounded-xl font-medium text-sm text-white hover:bg-rose-700 active:bg-rose-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-2 transition-colors duration-150']) }}>
    {{ $slot }}
</button>
