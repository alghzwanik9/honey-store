<x-layout title="{{ $product->name }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" dir="rtl">

        {{-- Breadcrumbs --}}
        <nav aria-label="مسار التصفح" class="flex flex-wrap mb-6 text-sm items-center gap-2 text-slate-600">
            <a href="/" class="hover:text-brand-gold-text transition-colors font-medium">الرئيسية</a>
            <svg class="w-4 h-4 text-slate-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            @if ($product->category)
                <a href="/?category={{ $product->category->slug }}"
                    class="hover:text-brand-gold-text transition-colors font-medium">{{ $product->category->name }}</a>
                <svg class="w-4 h-4 text-slate-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            @endif
            <span class="text-brand-navy font-medium">{{ $product->name }}</span>
        </nav>

        <div class="surface-card overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2">

                {{-- Product Image --}}
                <div class="relative bg-brand-cream flex items-center justify-center p-6 sm:p-10 min-h-[320px] sm:min-h-[460px] lg:border-e border-b lg:border-b-0 border-slate-200/80">
                    <div class="absolute top-4 start-4 z-10 flex flex-wrap gap-2">
                        @if ($product->stock > 0 && $product->stock <= 5)
                            <span class="badge-soft-warning bg-amber-50/95 backdrop-blur-sm">كمية محدودة</span>
                        @endif
                        @if ($product->stock > 0)
                            <span class="badge-soft-success bg-emerald-50/95 backdrop-blur-sm">متوفر في المخزن</span>
                        @else
                            <span class="badge-soft-danger bg-rose-50/95 backdrop-blur-sm">نفذت الكمية</span>
                        @endif
                    </div>

                    @php
                        $imageUrl = $product->image_url
                            ? Storage::url($product->image_url)
                            : ($product->category && $product->category->image
                                ? Storage::url($product->category->image)
                                : null);
                    @endphp

                    @if ($imageUrl)
                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="eager"
                            class="max-w-full max-h-[420px] object-contain rounded-xl">
                    @else
                        <div class="flex flex-col items-center justify-center text-slate-500 gap-3 py-12">
                            <svg class="w-16 h-16 stroke-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-sm text-slate-600">لا توجد صورة متوفرة</span>
                        </div>
                    @endif
                </div>

                {{-- Product Details --}}
                <div class="p-6 sm:p-10 flex flex-col gap-6 text-start">
                    <div>
                        @if ($product->category)
                            <span class="badge-soft-gold mb-3">{{ $product->category->name }}</span>
                        @endif
                        <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy leading-snug">
                            {{ $product->name }}
                        </h1>
                    </div>

                    {{-- Price & Weight --}}
                    <div class="flex flex-wrap items-center gap-6 p-4 sm:p-6 bg-brand-cream rounded-xl border border-slate-200/80">
                        <div>
                            <span class="text-xs font-medium text-slate-600 block mb-1">السعر</span>
                            @if ($product->sale_price > 0)
                                <div class="flex items-baseline gap-2 flex-wrap">
                                    <span class="flex items-center gap-1 text-emerald-700">
                                        <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-2xl sm:text-3xl font-bold">{{ number_format($product->sale_price) }}</span>
                                        <x-currency-symbol class="text-emerald-700 text-base" />
                                    </span>
                                    <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-sm text-slate-600 line-through">
                                        {{ number_format($product->price) }}
                                    </span>
                                </div>
                            @else
                                <div class="flex items-baseline gap-1 text-brand-navy">
                                    <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-2xl sm:text-3xl font-bold">{{ number_format($product->price) }}</span>
                                    <x-currency-symbol class="text-slate-600 text-base" />
                                </div>
                            @endif
                        </div>

                        @if ($product->weight)
                            <div class="h-10 w-px bg-slate-200 hidden sm:block" aria-hidden="true"></div>
                            <div>
                                <span class="text-xs font-medium text-slate-600 block mb-1">الوزن</span>
                                <span class="text-base font-semibold text-brand-navy">{{ $product->weight }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Description (sanitized HTML) --}}
                    @if ($product->safe_description !== '')
                        <div class="text-slate-700 text-sm sm:text-base leading-relaxed max-w-[65ch]">
                            <h2 class="text-base font-semibold text-brand-navy mb-2">عن هذا المنتج</h2>
                            <div class="space-y-2">
                                {!! $product->safe_description !!}
                            </div>
                        </div>
                    @endif

                    {{-- Key Assurances --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-slate-50 px-4 py-3 rounded-xl border border-slate-200/80 flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-brand-gold-dark shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span class="text-sm font-medium text-slate-800">طبيعي <span dir="ltr" class="inline-block whitespace-nowrap font-mono">100%</span></span>
                        </div>
                        <div class="bg-slate-50 px-4 py-3 rounded-xl border border-slate-200/80 flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-brand-gold-dark shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-sm font-medium text-slate-800">جودة مضمونة</span>
                        </div>
                    </div>

                    {{-- Add to Cart Form --}}
                    <div class="mt-auto pt-6 border-t border-slate-200/80">
                        <form action="{{ route('cart.add', $product) }}" method="POST"
                            x-data="{ qty: 1, max: {{ max(1, (int) $product->stock) }}, clamp() { this.qty = Math.min(this.max, Math.max(1, parseInt(this.qty, 10) || 1)); } }"
                            class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            @csrf
                            <div class="flex items-center justify-between bg-white border border-slate-300 rounded-xl h-12 sm:w-36 shrink-0 overflow-hidden">
                                <button type="button" aria-label="إنقاص الكمية"
                                    @click="if (qty > 1) qty--"
                                    :disabled="qty <= 1 || {{ $product->stock <= 0 ? 'true' : 'false' }}"
                                    class="w-11 h-full flex items-center justify-center text-slate-700 hover:bg-slate-100 disabled:opacity-40 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                    </svg>
                                </button>
                                <label for="quantity" class="sr-only">الكمية</label>
                                <input type="number" id="quantity" name="quantity" x-model.number="qty" @change="clamp()"
                                    min="1" max="{{ max(1, (int) $product->stock) }}" @disabled($product->stock <= 0)
                                    class="w-12 h-full bg-transparent border-0 text-center font-mono font-semibold text-base text-brand-navy focus:ring-0 p-0" dir="ltr">
                                <button type="button" aria-label="زيادة الكمية"
                                    @click="if (qty < max) qty++"
                                    :disabled="qty >= max || {{ $product->stock <= 0 ? 'true' : 'false' }}"
                                    class="w-11 h-full flex items-center justify-center text-slate-700 hover:bg-slate-100 disabled:opacity-40 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>

                            <button type="submit" @disabled($product->stock <= 0)
                                class="flex-1 min-h-[48px] bg-brand-navy text-white hover:bg-brand-navy-light font-semibold px-6 rounded-xl transition-colors flex items-center justify-center gap-2 text-sm sm:text-base disabled:opacity-50 disabled:cursor-not-allowed">
                                @if ($product->stock > 0)
                                    <svg class="w-5 h-5 text-brand-gold-light shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <span>إضافة إلى السلة</span>
                                @else
                                    <span>نفذت الكمية حالياً</span>
                                @endif
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
