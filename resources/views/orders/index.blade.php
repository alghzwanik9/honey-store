<x-app-layout title="طلباتي">
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h1 class="font-bold text-xl sm:text-2xl text-brand-navy">طلباتي</h1>
            <a href="/" class="text-sm font-medium text-brand-gold-text hover:text-brand-navy transition-colors">
                العودة للمتجر
            </a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" dir="rtl">
            @if (session('success'))
                <div role="status" class="alert-pastel-success mb-6">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div role="alert" class="alert-pastel-error mb-6">{{ session('error') }}</div>
            @endif

            @if ($orders->count() > 0)
                <div class="surface-card overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="data-table w-full text-sm text-start text-slate-700 whitespace-nowrap">
                            <thead class="text-xs font-semibold text-slate-600 bg-slate-50 border-b border-slate-200/80">
                                <tr>
                                    <th scope="col" class="text-start">رقم الطلب</th>
                                    <th scope="col" class="text-start">التاريخ</th>
                                    <th scope="col" class="text-start">الإجمالي</th>
                                    <th scope="col" class="text-start">حالة الدفع</th>
                                    <th scope="col" class="text-start">حالة الطلب</th>
                                    <th scope="col" class="text-start">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <th scope="row" class="font-semibold text-brand-navy text-start">
                                            <span dir="ltr" class="inline-block whitespace-nowrap font-mono">#{{ $order->id }}</span>
                                        </th>
                                        <td class="text-slate-600">
                                            <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-xs">{{ $order->created_at->format('Y-m-d') }}</span>
                                        </td>
                                        <td class="font-semibold text-brand-navy">
                                            <span class="inline-flex items-center gap-1">
                                                <span dir="ltr" class="inline-block whitespace-nowrap font-mono">{{ number_format($order->total_amount) }}</span>
                                                <x-currency-symbol class="text-slate-600 text-xs" />
                                            </span>
                                        </td>
                                        <td>
                                            @if ($order->payment_status == 'paid')
                                                <span class="badge-soft-success">مدفوع</span>
                                            @else
                                                <span class="badge-soft-warning">بانتظار الدفع</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($order->status == 'cancelled')
                                                <span class="badge-soft-danger">ملغي</span>
                                            @elseif ($order->status == 'completed')
                                                <span class="badge-soft-success">مكتمل</span>
                                            @else
                                                <span class="badge-soft-neutral">
                                                    {{ $order->status == 'shipped' ? 'تم الشحن' : 'جاري التحضير' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('orders.show', $order) }}"
                                                    class="inline-flex items-center min-h-[36px] px-3 rounded-lg bg-white border border-slate-300 text-slate-800 hover:bg-slate-50 text-xs font-medium transition-colors">
                                                    التفاصيل
                                                </a>

                                                @if ($order->payment_status != 'paid' && $order->status != 'cancelled')
                                                    <a href="{{ $order->whatsappUrl($storeWhatsappNumber ?? null) }}" target="_blank" rel="noopener noreferrer"
                                                        class="inline-flex items-center gap-1.5 min-h-[36px] px-3 rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 text-xs font-medium transition-colors">
                                                        <span>تأكيد عبر واتساب</span>
                                                    </a>
                                                @elseif ($order->payment_status == 'paid')
                                                    <a href="{{ route('orders.invoice', $order) }}"
                                                        class="inline-flex items-center gap-1 min-h-[36px] px-3 rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-medium transition-colors"
                                                        title="تحميل الفاتورة">
                                                        <span>الفاتورة</span>
                                                    </a>
                                                    <form action="{{ route('orders.email_invoice', $order) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit"
                                                            class="inline-flex items-center gap-1 min-h-[36px] px-3 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-medium transition-colors"
                                                            title="إرسال للبريد">
                                                            <span>إرسال</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($orders->hasPages())
                        <div class="p-4 border-t border-slate-100">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>
            @else
                <div class="surface-card text-center py-16 px-6">
                    <h2 class="text-lg font-semibold text-brand-navy mb-2">لا توجد طلبات حتى الآن</h2>
                    <p class="text-sm text-slate-600 mb-6">ابدأ باستكشاف تشكيلة العسل الطبيعي وإتمام أول طلب لك.</p>
                    <a href="/"
                        class="inline-flex items-center justify-center min-h-[44px] px-6 bg-brand-navy text-white hover:bg-brand-navy-light font-semibold text-sm rounded-xl transition-colors">
                        تصفح المنتجات
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
