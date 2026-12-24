@props([
    'product',
    'index' => 0,
    'badgeText' => null,
    'showCategory' => true,
    'headingTag' => 'h3',
])

@php
    $isLowStock = $product->stock > 0 && $product->stock <= 5;
    $isOutOfStock = $product->stock <= 0;
    $imageUrl = $product->displayImageUrl();
    $effectivePrice = $product->effectivePrice();
    $hasDiscount = $product->sale_price > 0 && $product->sale_price < $product->price;
@endphp

<article class="surface-card overflow-hidden flex flex-col h-full hover:shadow-calm-md hover:border-slate-300/80 transition-all duration-200 group">
    <a href="{{ route('products.show', $product) }}" class="flex flex-col grow">
        {{-- Product Image --}}
        <div class="relative aspect-square w-full bg-brand-cream/40 overflow-hidden p-4 border-b border-slate-100">
            {{-- Top Badges --}}
            <div class="absolute top-3 inset-x-3 z-10 flex items-center justify-between gap-2 pointer-events-none">
                <div>
                    @if ($isOutOfStock)
                        <span class="badge-soft-slate">نفذت الكمية</span>
                    @elseif ($isLowStock)
                        <span class="badge-soft-rose">ينفد قريباً</span>
                    @endif
                </div>
                <div>
                    @if ($badgeText)
                        <span class="badge-soft-gold">{{ $badgeText }}</span>
                    @endif
                </div>
            </div>

            <img src="{{ $imageUrl }}" alt="{{ $product->name }}"
                loading="{{ $index < 4 ? 'eager' : 'lazy' }}"
                class="w-full h-full object-contain group-hover:scale-[1.03] transition-transform duration-300">

            @if ($product->weight)
                <div class="absolute bottom-3 start-3 z-10 pointer-events-none">
                    <span class="inline-flex items-center bg-white/95 text-slate-700 border border-slate-200/90 text-xs font-medium px-2.5 py-0.5 rounded-full">
                        {{ $product->weight }}
                    </span>
                </div>
            @endif
        </div>

        {{-- Product Details --}}
        <div class="p-4 sm:p-5 flex flex-col grow justify-between gap-3 text-start">
            <div class="space-y-1.5">
                @if ($showCategory && $product->category)
                    <span class="text-xs font-medium text-brand-gold-text">
                        {{ $product->category->name }}
                    </span>
                @endif

                <{{ $headingTag }} class="text-sm sm:text-base font-semibold text-brand-navy group-hover:text-brand-gold-text transition-colors line-clamp-2 leading-snug">
                    {{ $product->name }}
                </{{ $headingTag }}>
            </div>

            {{-- Price --}}
            <div class="flex items-baseline gap-2 flex-wrap pt-1">
                @if ($hasDiscount)
                    <div class="flex items-baseline gap-1 text-emerald-700">
                        <span dir="ltr" class="ltr-data text-lg sm:text-xl font-bold">{{ number_format($effectivePrice) }}</span>
                        <x-currency-symbol class="text-emerald-700" />
                    </div>
                    <span dir="ltr" class="ltr-data text-xs text-slate-500 line-through">{{ number_format($product->price) }}</span>
                @else
                    <div class="flex items-baseline gap-1 text-brand-navy">
                        <span dir="ltr" class="ltr-data text-lg sm:text-xl font-bold">{{ number_format($effectivePrice) }}</span>
                        <x-currency-symbol class="text-brand-gold-text" />
                    </div>
                @endif
            </div>
        </div>
    </a>

    {{-- Add to Cart --}}
    <div class="px-4 pb-4 sm:px-5 sm:pb-5 pt-0">
        <form action="{{ route('cart.add', $product) }}" method="POST">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <button type="submit" @disabled($isOutOfStock)
                class="w-full py-2.5 px-4 rounded-xl text-sm font-medium flex items-center justify-center gap-2 transition-colors duration-150 cursor-pointer {{ $isOutOfStock ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : 'bg-brand-navy text-white hover:bg-brand-navy-light' }}">
                @if ($isOutOfStock)
                    <span>غير متوفر حالياً</span>
                @else
                    <svg class="w-4 h-4 text-brand-gold-light shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>أضف للسلة</span>
                @endif
            </button>
        </form>
    </div>
</article>
