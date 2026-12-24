<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-brand-navy border border-brand-navy rounded-xl font-medium text-sm text-white hover:bg-brand-navy-light focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-gold disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-150 cursor-pointer']) }}>
    {{ $slot }}
</button>
