<x-layout title="تفاصيل الطلب #{{ $order->id }}">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" dir="rtl">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy">
                        طلب رقم <span dir="ltr" class="inline-block whitespace-nowrap font-mono">#{{ $order->id }}</span>
                    </h1>
                    @if ($order->payment_status == 'paid')
                        <span class="badge-soft-success">مدفوع</span>
                    @else
                        <span class="badge-soft-warning">بانتظار الدفع</span>
                    @endif
                    @if ($order->status == 'cancelled')
                        <span class="badge-soft-danger">ملغي</span>
                    @endif
                </div>
                <p class="text-sm text-slate-600 mt-1.5">
                    تاريخ الطلب: <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-xs">{{ $order->created_at->format('Y-m-d h:i A') }}</span>
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if ($order->payment_status == 'paid')
                    <a href="{{ route('orders.invoice', $order) }}"
                        class="inline-flex items-center gap-2 min-h-[44px] bg-white border border-slate-300 text-slate-800 px-5 rounded-xl hover:bg-slate-50 transition-colors font-medium text-sm">
                        <svg class="w-4 h-4 text-brand-gold-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>تحميل الفاتورة</span>
                    </a>
                @elseif ($order->status != 'cancelled')
                    <a href="{{ $order->whatsappUrl($storeWhatsappNumber ?? null) }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 min-h-[44px] bg-emerald-700 text-white px-5 rounded-xl hover:bg-emerald-800 transition-colors font-semibold text-sm">
                        <span>تأكيد الدفع عبر واتساب</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Order Status Section -->
        <section class="surface-card p-6 sm:p-8 mb-6">
            <h2 class="text-base font-semibold text-brand-navy mb-6 pb-3 border-b border-slate-100">حالة الطلب</h2>

            @if ($order->status == 'cancelled')
                <div role="status" class="alert-pastel-error">
                    <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>تم إلغاء هذا الطلب. إذا كان لديك أي استفسار، يسعدنا تواصلك معنا عبر الواتساب.</span>
                </div>
            @else
                <div class="relative px-2 sm:px-6">
                    <div class="absolute top-5 inset-x-8 h-1 bg-slate-200 rounded-full z-0" aria-hidden="true"></div>
                    <div class="absolute top-5 start-8 h-1 bg-emerald-600 rounded-full z-0 transition-all duration-500"
                        style="width: {{ $order->status == 'completed' ? 'calc(100% - 4rem)' : ($order->status == 'shipped' ? 'calc(50% - 2rem)' : '0%') }}"
                        aria-hidden="true"></div>

                    <div class="relative z-10 flex justify-between w-full">
                        <div class="flex flex-col items-center gap-2 text-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center border-2 bg-emerald-600 border-emerald-600 text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <span class="text-xs sm:text-sm font-medium text-emerald-800">تم الاستلام</span>
                        </div>

                        <div class="flex flex-col items-center gap-2 text-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center border-2 {{ in_array($order->status, ['shipped', 'completed']) ? 'bg-emerald-600 border-emerald-600 text-white' : 'bg-white border-slate-300 text-slate-400' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                            </div>
                            <span class="text-xs sm:text-sm font-medium {{ in_array($order->status, ['shipped', 'completed']) ? 'text-emerald-800' : 'text-slate-600' }}">تم الشحن</span>
                        </div>

                        <div class="flex flex-col items-center gap-2 text-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center border-2 {{ $order->status == 'completed' ? 'bg-emerald-600 border-emerald-600 text-white' : 'bg-white border-slate-300 text-slate-400' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="text-xs sm:text-sm font-medium {{ $order->status == 'completed' ? 'text-emerald-800' : 'text-slate-600' }}">تم التوصيل</span>
                        </div>
                    </div>
                </div>
            @endif
        </section>

        <!-- Order Items & Summary -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <div class="lg:col-span-2 surface-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="data-table w-full text-sm text-start">
                        <thead class="text-xs font-semibold text-slate-600 bg-slate-50 border-b border-slate-200/80">
                            <tr>
                                <th scope="col" class="text-start">المنتج</th>
                                <th scope="col" class="text-center">الكمية</th>
                                <th scope="col" class="text-start">السعر</th>
                                <th scope="col" class="text-start">المجموع</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="font-medium text-brand-navy">{{ $item->product?->name ?? 'منتج غير متوفر' }}</td>
                                    <td class="text-center">
                                        <span dir="ltr" class="inline-block whitespace-nowrap font-mono">{{ $item->quantity }}</span>
                                    </td>
                                    <td class="text-slate-700">
                                        <span class="inline-flex items-center gap-1">
                                            <span dir="ltr" class="inline-block whitespace-nowrap font-mono">{{ number_format($item->price, 2) }}</span>
                                            <x-currency-symbol class="text-slate-600 text-xs" />
                                        </span>
                                    </td>
                                    <td class="font-semibold text-brand-navy">
                                        <span class="inline-flex items-center gap-1">
                                            <span dir="ltr" class="inline-block whitespace-nowrap font-mono">{{ number_format($item->price * $item->quantity) }}</span>
                                            <x-currency-symbol class="text-slate-600 text-xs" />
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Summary Card -->
            <aside class="lg:col-span-1 surface-card p-6 sticky top-24">
                <h2 class="text-base font-semibold text-brand-navy mb-4 pb-3 border-b border-slate-100">ملخص الطلب</h2>
                <div class="space-y-3 text-sm border-b border-slate-100 pb-4 mb-4">
                    <div class="flex justify-between text-slate-600">
                        <span>المجموع الفرعي</span>
                        <span class="inline-flex items-center gap-1 text-brand-navy font-medium">
                            <span dir="ltr" class="inline-block whitespace-nowrap font-mono">{{ number_format($order->total_amount, 2) }}</span>
                            <x-currency-symbol class="text-slate-600 text-xs" />
                        </span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>الشحن</span>
                        <span class="text-emerald-700 font-medium">يُنسّق عبر الواتساب</span>
                    </div>
                </div>
                <div class="flex justify-between items-baseline mb-6">
                    <span class="font-semibold text-brand-navy text-sm">الإجمالي</span>
                    <span class="inline-flex items-center gap-1 text-brand-navy">
                        <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-2xl font-bold">{{ number_format($order->total_amount) }}</span>
                        <x-currency-symbol class="text-slate-600 text-xs" />
                    </span>
                </div>

                <dl class="bg-brand-cream p-4 rounded-xl border border-slate-200/80 text-xs text-slate-700 space-y-2.5 leading-relaxed">
                    <div>
                        <dt class="text-slate-600 font-medium">طريقة الدفع</dt>
                        <dd class="font-medium text-brand-navy mt-0.5">{{ $order->payment_method_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-600 font-medium">العنوان</dt>
                        <dd class="font-medium text-brand-navy mt-0.5">{{ $order->address ?? 'غير محدد' }}@if($order->city) — {{ $order->city }}@endif</dd>
                    </div>
                    @if ($order->customer_phone)
                        <div>
                            <dt class="text-slate-600 font-medium">رقم الجوال</dt>
                            <dd class="mt-0.5"><span dir="ltr" class="inline-block whitespace-nowrap font-mono font-medium text-brand-navy">{{ $order->customer_phone }}</span></dd>
                        </div>
                    @endif
                </dl>
            </aside>
        </div>
    </div>
</x-layout>
