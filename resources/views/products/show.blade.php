<x-layout title="{{ $product->name }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" dir="rtl">

        {{-- Breadcrumbs --}}
        <nav aria-label="مسار التنقل" class="flex flex-wrap items-center gap-2 mb-6 text-sm text-slate-600">
            <a href="/" class="hover:text-brand-navy transition-colors">الرئيسية</a>
            <span class="text-slate-400" aria-hidden="true">/</span>
            @if ($product->category)
                <a href="/?category={{ $product->category->slug }}" class="hover:text-brand-navy transition-colors">
                    {{ $product->category->name }}
                </a>
                <span class="text-slate-400" aria-hidden="true">/</span>
            @endif
            <span class="text-brand-navy font-medium">{{ $product->name }}</span>
        </nav>

        @php
            $imageUrl = $product->displayImageUrl();
            $effectivePrice = $product->effectivePrice();
            $hasDiscount = $product->sale_price > 0 && $product->sale_price < $product->price;
        @endphp

        {{-- Main Product Card --}}
        <div class="surface-card overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2">

                {{-- Product Image --}}
                <div class="relative bg-brand-cream/50 min-h-[340px] sm:min-h-[460px] flex items-center justify-center p-8 border-b lg:border-b-0 lg:border-e border-slate-200/80">
                    <div class="absolute top-4 start-4 z-10 flex flex-wrap gap-2">
                        @if ($product->stock > 0)
                            <span class="badge-soft-emerald">متوفر في المخزن</span>
                            @if ($product->stock <= 5)
                                <span class="badge-soft-rose">كمية محدودة</span>
                            @endif
                        @else
                            <span class="badge-soft-slate">نفذت الكمية</span>
                        @endif
                    </div>

                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}"
                        class="max-w-full max-h-[400px] object-contain">
                </div>

                {{-- Product Details --}}
                <div class="p-6 sm:p-10 flex flex-col justify-between gap-8 text-start">
                    <div class="space-y-6">
                        <div class="space-y-2">
                            @if ($product->category)
                                <span class="badge-soft-gold">{{ $product->category->name }}</span>
                            @endif
                            <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy leading-snug">
                                {{ $product->name }}
                            </h1>
                        </div>

                        {{-- Price & Weight Bar --}}
                        <div class="flex flex-wrap items-center gap-6 bg-brand-cream/70 p-5 rounded-xl border border-slate-200/80">
                            <div>
                                <span class="block text-xs font-medium text-slate-600 mb-1">السعر</span>
                                @if ($hasDiscount)
                                    <div class="flex items-baseline gap-2.5 flex-wrap">
                                        <span class="inline-flex items-baseline gap-1 text-emerald-700">
                                            <span dir="ltr" class="ltr-data text-2xl sm:text-3xl font-bold">{{ number_format($effectivePrice) }}</span>
                                            <x-currency-symbol class="text-emerald-700" />
                                        </span>
                                        <span dir="ltr" class="ltr-data text-sm text-slate-500 line-through">
                                            {{ number_format($product->price) }} ر.س
                                        </span>
                                    </div>
                                @else
                                    <span class="inline-flex items-baseline gap-1 text-brand-navy">
                                        <span dir="ltr" class="ltr-data text-2xl sm:text-3xl font-bold">{{ number_format($effectivePrice) }}</span>
                                        <x-currency-symbol class="text-brand-gold-text" />
                                    </span>
                                @endif
                            </div>

                            @if ($product->weight)
                                <div class="h-10 w-px bg-slate-200 hidden sm:block" aria-hidden="true"></div>
                                <div>
                                    <span class="block text-xs font-medium text-slate-600 mb-1">الوزن</span>
                                    <span class="text-base font-semibold text-brand-navy">{{ $product->weight }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- Description --}}
                        @if (filled($product->description))
                            <div class="space-y-2">
                                <h2 class="text-sm font-semibold text-brand-navy">عن هذا المنتج</h2>
                                <div class="text-sm sm:text-base text-slate-700 leading-relaxed space-y-2">
                                    {!! str($product->description ?? '')->sanitizeHtml() !!}
                                </div>
                            </div>
                        @endif

                        {{-- Quality Guarantees --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-brand-cream/60 px-4 py-3 rounded-xl border border-slate-200/70 flex items-center gap-2.5">
                                <svg class="w-5 h-5 text-brand-gold-text shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                <span class="text-sm font-medium text-brand-navy">طبيعي 100%</span>
                            </div>
                            <div class="bg-brand-cream/60 px-4 py-3 rounded-xl border border-slate-200/70 flex items-center gap-2.5">
                                <svg class="w-5 h-5 text-brand-gold-text shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-sm font-medium text-brand-navy">جودة مضمونة</span>
                            </div>
                        </div>
                    </div>

                    {{-- Add to Cart Form --}}
                    <div class="pt-6 border-t border-slate-200/80">
                        <form action="{{ route('cart.add', $product) }}" method="POST"
                            class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            @csrf
                            <div class="inline-flex items-center justify-between bg-brand-cream border border-slate-300 rounded-xl p-1 shrink-0">
                                <button type="button" aria-label="تقليل الكمية"
                                    onclick="this.parentNode.querySelector('input[type=number]').stepDown()"
                                    class="w-10 h-10 inline-flex items-center justify-center rounded-lg text-brand-navy hover:bg-white transition-colors cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                    </svg>
                                </button>
                                <label for="quantity" class="sr-only">الكمية</label>
                                <input type="number" id="quantity" name="quantity" min="1"
                                    max="{{ max(1, $product->stock) }}" value="1"
                                    class="w-14 bg-transparent border-0 text-center font-mono font-semibold text-base text-brand-navy focus:ring-0 p-0">
                                <button type="button" aria-label="زيادة الكمية"
                                    onclick="this.parentNode.querySelector('input[type=number]').stepUp()"
                                    class="w-10 h-10 inline-flex items-center justify-center rounded-lg text-brand-navy hover:bg-white transition-colors cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>

                            <button type="submit" @disabled($product->stock <= 0)
                                class="flex-1 bg-brand-navy text-white hover:bg-brand-navy-light font-medium py-3 px-6 rounded-xl transition-colors flex items-center justify-center gap-2 text-sm sm:text-base disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                                @if ($product->stock > 0)
                                    <svg class="w-5 h-5 text-brand-gold-light shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <span>إضافة إلى سلة التسوق</span>
                                @else
                                    <span>نفذت الكمية حالياً</span>
                                @endif
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if (isset($relatedProducts) && $relatedProducts->count() > 0)
            <section class="mt-14">
                <div class="flex items-center justify-between mb-6 pb-3 border-b border-slate-200/80">
                    <h2 class="text-xl sm:text-2xl font-bold text-brand-navy">منتجات قد تعجبك</h2>
                    <a href="/" class="text-sm font-medium text-brand-gold-text hover:text-brand-navy transition-colors">
                        عرض الكل
                    </a>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach ($relatedProducts as $index => $relatedProduct)
                        <x-product-card :product="$relatedProduct" :index="$index" heading-tag="h3" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layout>
