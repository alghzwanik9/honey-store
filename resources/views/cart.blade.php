<x-layout title="سلة المشتريات">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" dir="rtl">
        <div class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy">سلة المشتريات</h1>
            <p class="text-sm text-slate-600 mt-1">راجع منتجاتك قبل المتابعة لإتمام الطلب.</p>
        </div>

        @if (empty($cart) || count($cart) == 0)
            <div class="surface-card py-16 px-6 text-center max-w-xl mx-auto">
                <div class="w-16 h-16 bg-brand-cream border border-slate-200 rounded-2xl flex items-center justify-center mx-auto mb-4 text-slate-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-brand-navy mb-2">سلة المشتريات فارغة</h2>
                <p class="text-sm text-slate-600 mb-6 leading-relaxed">لم تضف أي منتجات بعد. تصفّح تشكيلة العسل الطبيعي واختر ما يناسبك.</p>
                <a href="/"
                    class="inline-flex items-center justify-center min-h-[48px] bg-brand-navy text-white hover:bg-brand-navy-light font-semibold text-sm px-8 rounded-xl transition-colors">
                    ابدأ التسوق
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                <!-- Cart Items -->
                <div class="lg:col-span-2 surface-card overflow-hidden">
                    <div class="divide-y divide-slate-100">
                        @foreach ($cart as $id => $details)
                            <div class="flex gap-4 sm:gap-5 p-4 sm:p-6 hover:bg-slate-50/60 transition-colors">
                                <!-- Image -->
                                <div class="w-20 h-20 sm:w-24 sm:h-24 shrink-0 bg-brand-cream rounded-xl overflow-hidden border border-slate-200/80">
                                    @if (!empty($details['image_url']))
                                        <img src="{{ Str::startsWith($details['image_url'], ['http', '/']) ? $details['image_url'] : asset('storage/' . $details['image_url']) }}"
                                            alt="{{ $details['name'] }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-500">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <!-- Details -->
                                <div class="flex-1 min-w-0 flex flex-col justify-between gap-2">
                                    <div>
                                        <h2 class="text-sm sm:text-base font-semibold text-brand-navy leading-snug">
                                            <a href="{{ route('products.show', ['product' => $details['slug']]) }}"
                                                class="hover:text-brand-gold-text transition-colors">
                                                {{ $details['name'] }}
                                            </a>
                                        </h2>
                                        <p class="text-xs sm:text-sm text-slate-600 mt-1 flex items-center gap-1.5 flex-wrap">
                                            <span>الكمية: <span dir="ltr" class="inline-block whitespace-nowrap font-mono font-medium">{{ $details['quantity'] }}</span></span>
                                            <span class="text-slate-300" aria-hidden="true">·</span>
                                            <span class="flex items-center gap-1">
                                                <span dir="ltr" class="inline-block whitespace-nowrap font-mono">{{ number_format($details['price']) }}</span>
                                                <x-currency-symbol class="text-slate-600 text-xs" />
                                            </span>
                                        </p>
                                    </div>

                                    <div class="flex items-center justify-between gap-3 pt-1">
                                        <span class="flex items-center gap-1 text-brand-navy">
                                            <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-base sm:text-lg font-bold">{{ number_format($details['price'] * $details['quantity']) }}</span>
                                            <x-currency-symbol class="text-slate-600 text-xs sm:text-sm" />
                                        </span>

                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit"
                                                class="inline-flex items-center gap-1.5 text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                <span>حذف</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Summary -->
                <aside class="lg:col-span-1 surface-card p-6 sticky top-24">
                    <h2 class="text-lg font-semibold text-brand-navy pb-4 border-b border-slate-100 mb-4">ملخص الطلب</h2>

                    <div class="space-y-3 text-sm mb-6">
                        <div class="flex justify-between text-slate-600">
                            <span>المجموع الفرعي</span>
                            <span class="flex items-center gap-1 text-brand-navy font-medium">
                                <span dir="ltr" class="inline-block whitespace-nowrap font-mono">{{ number_format($total) }}</span>
                                <x-currency-symbol class="text-slate-600 text-xs" />
                            </span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>الدفع والتوصيل</span>
                            <span class="text-emerald-700 font-medium">عبر الواتساب</span>
                        </div>
                        <div class="flex justify-between items-baseline text-brand-navy border-t border-slate-200/80 pt-4 mt-4">
                            <span class="font-semibold text-base">الإجمالي</span>
                            <span class="flex items-center gap-1 text-brand-navy">
                                <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-2xl font-bold">{{ number_format($total) }}</span>
                                <x-currency-symbol class="text-slate-600 text-sm" />
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.index') }}"
                        class="w-full min-h-[48px] bg-brand-navy text-white hover:bg-brand-navy-light font-semibold text-sm rounded-xl transition-colors flex items-center justify-center gap-2">
                        <span>المتابعة لإتمام الطلب</span>
                        <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>

                    <div class="mt-4 text-center">
                        <a href="/" class="text-sm font-medium text-brand-gold-text hover:text-brand-navy transition-colors">
                            متابعة التسوق
                        </a>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</x-layout>
