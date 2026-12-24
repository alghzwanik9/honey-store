<x-layout title="سلة المشتريات">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" dir="rtl">
        <div class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy">سلة المشتريات</h1>
            <p class="text-sm text-slate-600 mt-1">راجع المنتجات المختارة قبل الانتقال لتأكيد الطلب عبر واتساب.</p>
        </div>

        @if (empty($cart) || count($cart) == 0)
            <div class="surface-card py-16 px-6 text-center max-w-xl mx-auto">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-brand-cream border border-slate-200/80 flex items-center justify-center mb-5 text-slate-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-brand-navy mb-2">سلتك بانتظار عسلنا الفاخر</h2>
                <p class="text-sm text-slate-600 mb-6 leading-relaxed">
                    تبدو سلة مشترياتك خالية حالياً، ما رأيك باكتشاف تشكيلتنا الطبيعية؟
                </p>
                <a href="/"
                    class="inline-flex items-center justify-center bg-brand-navy text-white hover:bg-brand-navy-light font-medium text-sm py-3 px-8 rounded-xl transition-colors">
                    ابدأ التسوق الآن
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                {{-- Cart Items --}}
                <div class="lg:col-span-2 surface-card divide-y divide-slate-100">
                    @foreach ($cart as $id => $details)
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-5">
                            <div class="flex items-center gap-4 flex-1 min-w-0">
                                <div class="w-20 h-20 shrink-0 bg-brand-cream/60 rounded-xl overflow-hidden border border-slate-200/70 p-1.5">
                                    <img src="{{ !empty($details['image_url']) ? (Str::startsWith($details['image_url'], ['http', '/']) ? $details['image_url'] : asset('storage/' . $details['image_url'])) : asset('images/jar-plain.png') }}"
                                        alt="{{ $details['name'] }}" class="w-full h-full object-contain">
                                </div>

                                <div class="flex-1 min-w-0 space-y-1">
                                    <h2 class="text-base font-semibold text-brand-navy leading-snug">
                                        <a href="{{ route('products.show', ['product' => $details['slug']]) }}"
                                            class="hover:text-brand-gold-text transition-colors">
                                            {{ $details['name'] }}
                                        </a>
                                    </h2>
                                    <p class="text-sm text-slate-600">
                                        الكمية: <span dir="ltr" class="ltr-data font-medium text-brand-navy">{{ $details['quantity'] }}</span>
                                    </p>
                                    <div class="flex items-baseline gap-1 text-sm text-slate-700">
                                        <span dir="ltr" class="ltr-data font-medium">{{ number_format($details['price']) }}</span>
                                        <x-currency-symbol class="text-slate-600 text-xs" />
                                        <span class="text-xs text-slate-500">/ للقطعة</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                                <div class="text-base sm:text-lg font-bold text-brand-navy flex items-baseline gap-1">
                                    <span dir="ltr" class="ltr-data">{{ number_format($details['price'] * $details['quantity']) }}</span>
                                    <x-currency-symbol class="text-brand-gold-text" />
                                </div>

                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <button type="submit"
                                        class="inline-flex items-center gap-1.5 text-rose-700 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 border border-rose-200/70 text-xs font-medium px-3 py-1.5 rounded-lg transition-colors cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        <span>حذف</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Order Summary --}}
                <aside class="lg:col-span-1 surface-card p-6 sticky top-24 space-y-6">
                    <h2 class="text-lg font-bold text-brand-navy pb-3 border-b border-slate-100">ملخص الطلب</h2>

                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>المجموع الفرعي</span>
                            <span class="inline-flex items-baseline gap-1 font-medium text-brand-navy">
                                <span dir="ltr" class="ltr-data">{{ number_format($total) }}</span>
                                <x-currency-symbol class="text-slate-600 text-xs" />
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-base font-bold text-brand-navy pt-3 border-t border-slate-100">
                            <span>الإجمالي</span>
                            <span class="inline-flex items-baseline gap-1 text-brand-navy">
                                <span dir="ltr" class="ltr-data text-xl">{{ number_format($total) }}</span>
                                <x-currency-symbol class="text-brand-gold-text" />
                            </span>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <a href="{{ route('checkout.index') }}"
                            class="w-full bg-brand-navy text-white hover:bg-brand-navy-light font-medium text-sm py-3 px-4 rounded-xl transition-colors flex items-center justify-center gap-2">
                            <span>إتمام الطلب</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>

                        <a href="/"
                            class="w-full bg-white text-brand-navy border border-slate-300 hover:bg-brand-cream font-medium text-sm py-2.5 px-4 rounded-xl transition-colors block text-center">
                            متابعة التسوق
                        </a>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</x-layout>
