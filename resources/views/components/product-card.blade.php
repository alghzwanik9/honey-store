@props([
    'product',
    'isNew' => false,
    'showCategory' => false,
    'eager' => false,
    'headingTag' => 'h3',
])

@php
    $isLowStock = $product->stock > 0 && $product->stock <= 5;
    $categoryName = $product->category ? $product->category->name : '';
    $imageUrl = $product->image_url
        ? Storage::url($product->image_url)
        : ($product->category && $product->category->image
            ? Storage::url($product->category->image)
            : null);
@endphp

<article class="surface-card overflow-hidden flex flex-col h-full hover:shadow-calm-md hover:border-slate-300 transition-all duration-200 group relative">
    <a href="{{ route('products.show', $product->slug) }}" class="flex flex-col flex-1">
        {{-- Product Image Frame --}}
        <div class="relative aspect-[4/3] sm:aspect-square w-full bg-brand-cream overflow-hidden">
            <div class="absolute top-3 inset-x-3 z-10 flex items-start justify-between gap-2 pointer-events-none">
                <div>
                    @if ($isLowStock)
                        <span class="badge-soft-danger backdrop-blur-sm bg-rose-50/95">كمية محدودة</span>
                    @endif
                </div>
                <div>
                    @if ($isNew)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-brand-navy/90 text-brand-gold-light backdrop-blur-sm">
                            جديد
                        </span>
                    @endif
                </div>
            </div>

            @if ($imageUrl)
                <img src="{{ $imageUrl }}" alt="{{ $product->name }}"
                    loading="{{ $eager ? 'eager' : 'lazy' }}"
                    class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
            @else
                <div class="w-full h-full flex flex-col items-center justify-center text-slate-500 gap-2 p-4">
                    <svg class="w-10 h-10 stroke-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-xs text-slate-600">لا توجد صورة</span>
                </div>
            @endif
        </div>

        {{-- Product Info --}}
        <div class="p-4 sm:p-5 flex flex-col flex-1 gap-2">
            <div class="flex items-center justify-between gap-2 min-h-[22px]">
                @if ($showCategory && $categoryName)
                    <span class="text-xs font-medium text-brand-gold-text truncate">{{ $categoryName }}</span>
                @else
                    <span></span>
                @endif
                @if ($product->weight)
                    <span class="badge-soft-neutral text-[11px] px-2 py-0.5 whitespace-nowrap shrink-0">
                        {{ $product->weight }}
                    </span>
                @endif
            </div>

            <{{ $headingTag }} class="text-sm sm:text-base font-semibold text-brand-navy group-hover:text-brand-gold-text transition-colors line-clamp-2 leading-snug">
                {{ $product->name }}
            </{{ $headingTag }}>

            {{-- Pricing --}}
            <div class="mt-auto pt-2 flex items-baseline gap-2 flex-wrap">
                @if ($product->sale_price > 0)
                    <span class="flex items-center gap-1 text-emerald-700">
                        <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-lg sm:text-xl font-semibold">{{ number_format($product->sale_price) }}</span>
                        <x-currency-symbol class="text-emerald-700 text-xs sm:text-sm" />
                    </span>
                    <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-xs text-slate-600 line-through">
                        {{ number_format($product->price) }}
                    </span>
                @else
                    <span class="flex items-center gap-1 text-brand-navy">
                        <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-lg sm:text-xl font-semibold">{{ number_format($product->price) }}</span>
                        <x-currency-symbol class="text-slate-600 text-xs sm:text-sm" />
                    </span>
                @endif
            </div>
        </div>
    </a>

    {{-- Add to Cart --}}
    <div class="px-4 pb-4 sm:px-5 sm:pb-5">
        <form action="{{ route('cart.add', $product) }}" method="POST"
            x-data="{ adding: false }"
            @submit="adding = true"
            @pageshow.window="adding = false">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <button type="submit" :disabled="adding"
                class="w-full min-h-[44px] bg-brand-navy text-white text-sm font-medium py-2.5 px-4 rounded-xl hover:bg-brand-navy-light active:scale-[0.99] disabled:opacity-60 transition-all duration-150 flex items-center justify-center gap-2">
                <svg class="w-4 h-4 text-brand-gold-light shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span x-text="adding ? 'جاري الإضافة...' : 'أضف للسلة'">أضف للسلة</span>
            </button>
        </form>
    </div>
</article>
