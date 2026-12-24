<x-layout title="تفاصيل الطلب #{{ $order->id }}">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-6" dir="rtl">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy">
                        تفاصيل الطلب <span dir="ltr" class="ltr-data">#{{ $order->id }}</span>
                    </h1>
                    @if ($order->payment_status == 'paid')
                        <span class="badge-soft-emerald">مدفوع</span>
                    @else
                        <span class="badge-soft-amber">غير مدفوع</span>
                    @endif
                </div>
                <p class="text-sm text-slate-600">
                    تاريخ الطلب: <span dir="ltr" class="ltr-data">{{ $order->created_at->format('Y-m-d h:i A') }}</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if ($order->payment_status == 'paid')
                    <a href="{{ route('orders.invoice', $order) }}"
                        class="inline-flex items-center gap-2 bg-white border border-slate-300 text-brand-navy hover:bg-brand-cream px-4 py-2.5 rounded-xl text-sm font-medium transition-colors">
                        <svg class="w-4 h-4 text-brand-gold-text" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>تحميل الفاتورة</span>
                    </a>
                @elseif (config('store.online_payments_enabled'))
                    @php
                        $isBnpl = in_array($order->payment_method, ['tamara', 'tabby']);
                        $paymentRoute = $isBnpl ? route('checkout.bnpl', $order) : route('checkout.payment', $order);
                    @endphp
                    <a href="{{ $paymentRoute }}"
                        class="inline-flex items-center gap-2 bg-brand-navy text-white hover:bg-brand-navy-light px-5 py-2.5 rounded-xl text-sm font-medium transition-colors">
                        <span>{{ $isBnpl ? 'إتمام الدفع (' . ($order->payment_method == 'tamara' ? 'تمارا' : 'تابي') . ')' : 'إتمام الدفع' }}</span>
                    </a>
                @else
                    <a href="{{ $whatsappUrl ?? app(\App\Services\WhatsAppOrderFormatter::class)->buildWhatsAppUrl($order) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition-colors">
                        <span>متابعة الطلب عبر واتساب</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- Order Status Card --}}
        <section class="surface-card p-6">
            <div class="flex items-center justify-between gap-4 pb-4 mb-6 border-b border-slate-100">
                <h2 class="text-base font-bold text-brand-navy">حالة الطلب</h2>
                @php
                    $statusBadge = match ($order->status) {
                        'completed' => 'badge-soft-emerald',
                        'shipped' => 'badge-soft-gold',
                        'cancelled' => 'badge-soft-rose',
                        default => 'badge-soft-slate',
                    };
                @endphp
                <span class="{{ $statusBadge }}">{{ $order->status_label }}</span>
            </div>

            @if ($order->status === 'cancelled')
                <div class="alert-pastel-error flex items-center gap-3 font-medium">
                    <svg class="w-5 h-5 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>تم إلغاء هذا الطلب. في حال وجود استفسار يمكنك التواصل معنا عبر واتساب.</span>
                </div>
            @else
                @php
                    $progressWidth = $order->status === 'completed' ? '100%' : ($order->status === 'shipped' ? '50%' : '0%');
                @endphp
                <div class="relative px-4 pt-1">
                    <div class="absolute top-5 inset-x-8 h-1 bg-slate-200 rounded-full" aria-hidden="true"></div>
                    <div class="absolute top-5 start-8 h-1 bg-emerald-600 rounded-full transition-all duration-300"
                        style="width: calc({{ $progressWidth }} - {{ $progressWidth === '0%' ? '0px' : '4rem' }});"
                        aria-hidden="true"></div>

                    <div class="relative z-10 flex justify-between">
                        <div class="flex flex-col items-center gap-2">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center border-2 border-white bg-emerald-600 text-white shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="text-xs sm:text-sm font-medium text-emerald-800">تم استلام الطلب</span>
                        </div>

                        <div class="flex flex-col items-center gap-2">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center border-2 border-white shadow-xs {{ in_array($order->status, ['shipped', 'completed']) ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                            </div>
                            <span class="text-xs sm:text-sm font-medium {{ in_array($order->status, ['shipped', 'completed']) ? 'text-emerald-800' : 'text-slate-500' }}">تم الشحن</span>
                        </div>

                        <div class="flex flex-col items-center gap-2">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center border-2 border-white shadow-xs {{ $order->status === 'completed' ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="text-xs sm:text-sm font-medium {{ $order->status === 'completed' ? 'text-emerald-800' : 'text-slate-500' }}">تم التوصيل</span>
                        </div>
                    </div>
                </div>
            @endif
        </section>

        {{-- Items & Summary --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <div class="lg:col-span-2 surface-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="data-table text-start">
                        <thead>
                            <tr>
                                <th class="text-start">المنتج</th>
                                <th class="text-center">الكمية</th>
                                <th class="text-start">السعر</th>
                                <th class="text-start">المجموع</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="font-medium text-brand-navy">{{ $item->product->name }}</td>
                                    <td class="text-center">
                                        <span dir="ltr" class="ltr-data text-slate-700">{{ $item->quantity }}</span>
                                    </td>
                                    <td>
                                        <span class="inline-flex items-baseline gap-1 text-slate-700">
                                            <span dir="ltr" class="ltr-data">{{ number_format($item->price, 2) }}</span>
                                            <x-currency-symbol class="text-slate-500 text-xs" />
                                        </span>
                                    </td>
                                    <td class="font-semibold text-brand-navy">
                                        <span class="inline-flex items-baseline gap-1">
                                            <span dir="ltr" class="ltr-data">{{ number_format($item->price * $item->quantity, 2) }}</span>
                                            <x-currency-symbol class="text-brand-gold-text text-xs" />
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <aside class="lg:col-span-1 surface-card p-6 space-y-5">
                <h2 class="text-base font-bold text-brand-navy pb-3 border-b border-slate-100">ملخص الطلب</h2>

                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>المجموع الفرعي</span>
                        <span class="inline-flex items-baseline gap-1 font-medium text-brand-navy">
                            <span dir="ltr" class="ltr-data">{{ number_format($order->total_amount, 2) }}</span>
                            <x-currency-symbol class="text-slate-600 text-xs" />
                        </span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>الشحن</span>
                        <span class="text-brand-navy font-medium">مجاني</span>
                    </div>
                    <div class="flex justify-between items-baseline pt-3 border-t border-slate-100 font-bold text-brand-navy">
                        <span>الإجمالي</span>
                        <span class="inline-flex items-baseline gap-1">
                            <span dir="ltr" class="ltr-data text-xl">{{ number_format($order->total_amount, 2) }}</span>
                            <x-currency-symbol class="text-brand-gold-text" />
                        </span>
                    </div>
                </div>

                <div class="bg-brand-cream/70 p-4 rounded-xl border border-slate-200/70 text-xs text-slate-700 space-y-2">
                    <p><span class="font-semibold text-brand-navy">طريقة الدفع:</span> {{ $order->payment_method_label }}</p>
                    <p><span class="font-semibold text-brand-navy">حالة الطلب:</span> {{ $order->status_label }}</p>
                    <p><span class="font-semibold text-brand-navy">العنوان:</span> {{ $order->address ?? 'غير محدد' }} - {{ $order->city }}</p>
                    <p class="flex items-center gap-1.5 flex-wrap">
                        <span class="font-semibold text-brand-navy">الجوال:</span>
                        <span dir="ltr" class="ltr-data text-brand-navy">{{ $order->customer_phone }}</span>
                    </p>
                </div>
            </aside>
        </div>
    </div>
</x-layout>
