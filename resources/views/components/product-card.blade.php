@props([
    'product',
    'index' => 0,
    'badgeText' => null,
    'showCategory' => true,
])

@php
    $staggerClass = 'stagger-' . (($index % 4) + 1);
    $isLowStock = $product->stock > 0 && $product->stock <= 5;
    $categoryName = $product->category ? $product->category->name : '';

    $badgeClasses = 'bg-brand-navy/90 text-brand-gold border-brand-gold/30';
    if (Str::contains($categoryName, 'مجرى')) {
        $badgeClasses = 'bg-white/90 text-gray-900 border-gray-200 shadow-md';
    } elseif (Str::contains($categoryName, ['سلام', 'سمرة'])) {
        $badgeClasses = 'bg-[#3E2723]/90 text-amber-100 border-[#5D4037] shadow-md';
    } elseif (Str::contains($categoryName, 'سدر')) {
        $badgeClasses = 'bg-[#D2691E]/90 text-white border-[#A0522D] shadow-md';
    } elseif (Str::contains($categoryName, 'قتاد')) {
        $badgeClasses = 'bg-[#FFD700]/90 text-amber-900 border-[#FFC107] shadow-md';
    } elseif (Str::contains($categoryName, 'ضهيانة')) {
        $badgeClasses = 'bg-[#FBC02D]/90 text-gray-900 border-[#F9A825] shadow-md';
    } elseif (Str::contains($categoryName, 'مورينقا')) {
        $badgeClasses = 'bg-brand-gold/20 backdrop-blur-md text-brand-gold-dark border-brand-gold shadow-sm';
    }

    $imageUrl = $product->image_url
        ? Storage::url($product->image_url)
        : ($product->category && $product->category->image
            ? Storage::url($product->category->image)
            : null);
@endphp

<div
    class="bg-brand-cream-light rounded-2xl shadow-sm border border-brand-gold/5 overflow-hidden flex flex-col h-full hover:shadow-2xl hover:-translate-y-1.5 transition-all duration-300 group animate-fade-in-up {{ $staggerClass }} relative">
    @if ($badgeText)
        <div class="absolute top-2 left-2 z-20">
            <span class="bg-brand-navy text-brand-gold text-[10px] font-black px-2.5 py-1 rounded-full shadow-md">
                {{ $badgeText }}
            </span>
        </div>
    @endif

    <a href="{{ route('products.show', $product) }}" class="flex flex-col grow">
        {{-- صورة المنتج --}}
        <div class="relative h-64 md:h-72 w-full bg-gray-50 overflow-hidden text-center">
            {{-- Badge: ينفد قريباً --}}
            @if ($isLowStock)
                <div class="absolute top-2 right-2 z-10">
                    <span
                        class="bg-red-500 text-white text-[10px] font-black px-2.5 py-1 rounded-full shadow-md animate-pulse">
                        ينفد قريباً
                    </span>
                </div>
            @endif

            {{-- Weight Label --}}
            <div class="absolute bottom-4 left-0 right-0 flex justify-center z-10 pointer-events-none">
                @if ($product->weight)
                    <span
                        class="{{ $badgeClasses }} text-[10px] md:text-xs font-bold px-3 py-0.5 md:py-1 rounded-full border shadow-lg tracking-wide backdrop-blur-sm">
                        {{ $product->weight }}
                    </span>
                @endif
            </div>

            @if ($imageUrl)
                <img src="{{ $imageUrl }}" alt="{{ $product->name }}"
                    loading="{{ $index < 4 ? 'eager' : 'lazy' }}"
                    class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
            @else
                <div class="w-full h-full flex items-center justify-center text-gray-200">
                    <div class="text-center">
                        <span class="text-4xl md:text-5xl block mb-2">🍯</span>
                        <span class="text-[10px] md:text-xs text-gray-300">لا توجد صورة</span>
                    </div>
                </div>
            @endif
        </div>

        {{-- معلومات المنتج --}}
        <div class="p-4 md:p-6 text-center flex flex-col items-center justify-between grow gap-2 md:gap-3 bg-brand-cream/50">
            <div class="w-full">
                @if ($showCategory && $product->category)
                    <span
                        class="text-xs font-medium tracking-wider text-brand-navy bg-brand-gold/10 border border-brand-gold/20 px-3 py-1 rounded-full mb-3 inline-block">
                        {{ $product->category->name }}
                    </span>
                @endif
                <h2
                    class="text-sm md:text-base font-semibold text-brand-navy mb-1 group-hover:text-brand-gold transition-colors line-clamp-2 leading-relaxed">
                    {{ $product->name }}
                </h2>
            </div>

            {{-- السعر --}}
            <div
                class="flex items-center justify-center gap-1.5 md:gap-2 mt-3 bg-brand-beige/50 px-4 md:px-5 py-1.5 md:py-2 rounded-full border border-brand-gold/5 flex-wrap">
                @if ($product->sale_price > 0)
                    <span
                        class="text-gray-400 font-medium text-xs md:text-sm line-through decoration-red-400/50 block w-full text-center -mb-1">{{ number_format($product->price) }}</span>
                    <div class="flex items-center gap-1">
                        <span
                            class="text-emerald-700 font-bold text-lg md:text-xl tabular-nums">{{ number_format($product->effectivePrice()) }}</span>
                        <x-currency-symbol class="text-emerald-700" />
                    </div>
                @else
                    <div class="flex items-center gap-1">
                        <span
                            class="text-brand-navy font-bold text-lg md:text-xl tabular-nums">{{ number_format($product->effectivePrice()) }}</span>
                        <x-currency-symbol class="text-brand-gold" />
                    </div>
                @endif
            </div>
        </div>
    </a>

    {{-- زر الإضافة للسلة --}}
    <div class="px-3 pb-3 md:px-6 md:pb-6 bg-brand-cream/50">
        <form action="{{ route('cart.add', $product) }}" method="POST">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <button type="submit"
                class="w-full bg-brand-navy text-white font-medium text-[13px] md:text-sm py-2.5 md:py-3 px-3 md:px-6 rounded-xl hover:bg-brand-gold hover:text-brand-navy transition-all duration-300 flex items-center justify-center gap-2 group/btn shadow-md hover:shadow-brand-gold/20 btn-glow">
                <span>أضف للسلة</span>
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4 md:h-5 md:w-5 transform group-hover/btn:scale-110 transition-transform text-brand-gold group-hover/btn:text-brand-navy"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </button>
        </form>
    </div>
</div>
