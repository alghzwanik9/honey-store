<x-app-layout title="طلباتي">
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h1 class="font-bold text-xl text-brand-navy leading-tight">
                {{ __('طلباتي') }}
            </h1>
            <a href="{{ route('home') }}"
                class="text-sm font-medium text-brand-gold-text hover:text-brand-navy transition-colors">
                تصفح المتجر
            </a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6" dir="rtl">
            @if (session('success'))
                <div class="alert-pastel-success font-medium" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert-pastel-error font-medium" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div class="surface-card overflow-hidden">
                @if ($orders->count() > 0)
                    @php
                        $whatsAppFormatter = app(\App\Services\WhatsAppOrderFormatter::class);
                    @endphp
                    <div class="overflow-x-auto">
                        <table class="data-table text-start">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-start">رقم الطلب</th>
                                    <th scope="col" class="text-start">التاريخ</th>
                                    <th scope="col" class="text-start">الإجمالي</th>
                                    <th scope="col" class="text-start">طريقة الدفع</th>
                                    <th scope="col" class="text-start">حالة الدفع</th>
                                    <th scope="col" class="text-start">حالة الطلب</th>
                                    <th scope="col" class="text-start">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    @php
                                        $statusBadge = match ($order->status) {
                                            'completed' => 'badge-soft-emerald',
                                            'shipped' => 'badge-soft-gold',
                                            'cancelled' => 'badge-soft-rose',
                                            default => 'badge-soft-slate',
                                        };
                                    @endphp
                                    <tr>
                                        <th scope="row" class="font-semibold text-brand-navy text-start">
                                            <span dir="ltr" class="ltr-data">#{{ $order->id }}</span>
                                        </th>
                                        <td class="text-slate-600">
                                            <span dir="ltr" class="ltr-data">{{ $order->created_at->format('Y-m-d') }}</span>
                                        </td>
                                        <td class="font-semibold text-brand-navy">
                                            <span class="inline-flex items-baseline gap-1">
                                                <span dir="ltr" class="ltr-data">{{ number_format($order->total_amount) }}</span>
                                                <x-currency-symbol class="text-brand-gold-text text-xs" />
                                            </span>
                                        </td>
                                        <td class="text-slate-700 font-medium">
                                            {{ $order->payment_method_label }}
                                        </td>
                                        <td>
                                            @if ($order->payment_status == 'paid')
                                                <span class="badge-soft-emerald">مدفوع</span>
                                            @else
                                                <span class="badge-soft-amber">غير مدفوع</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="{{ $statusBadge }}">
                                                {{ $order->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="flex flex-wrap items-center gap-3 text-xs font-medium">
                                                <a href="{{ route('orders.show', $order) }}"
                                                    class="text-brand-navy hover:text-brand-gold-text underline underline-offset-4 transition-colors">
                                                    عرض التفاصيل
                                                </a>

                                                @if ($order->payment_status != 'paid')
                                                    @if (config('store.online_payments_enabled'))
                                                        @if (in_array($order->payment_method, ['tamara', 'tabby']))
                                                            <a href="{{ route('checkout.bnpl', $order) }}"
                                                                class="text-brand-gold-text hover:text-brand-navy underline underline-offset-4">
                                                                إتمام الدفع ({{ $order->payment_method == 'tamara' ? 'تمارا' : 'تابي' }})
                                                            </a>
                                                        @else
                                                            <a href="{{ route('checkout.payment', $order) }}"
                                                                class="text-brand-gold-text hover:text-brand-navy underline underline-offset-4">
                                                                إتمام الدفع
                                                            </a>
                                                        @endif
                                                    @else
                                                        <a href="{{ $whatsAppFormatter->buildWhatsAppUrl($order) }}" target="_blank" rel="noopener noreferrer"
                                                            class="text-emerald-700 hover:text-emerald-800 underline underline-offset-4">
                                                            متابعة الطلب عبر واتساب
                                                        </a>
                                                    @endif
                                                @else
                                                    <a href="{{ route('orders.invoice', $order) }}"
                                                        class="inline-flex items-center gap-1 text-brand-navy bg-brand-cream hover:bg-brand-beige border border-slate-200 px-2.5 py-1 rounded-lg transition-colors"
                                                        title="تحميل الفاتورة">
                                                        <span>تحميل</span>
                                                    </a>

                                                    <form action="{{ route('orders.email_invoice', $order) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit"
                                                            class="inline-flex items-center gap-1 text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 px-2.5 py-1 rounded-lg transition-colors cursor-pointer"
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
                        <div class="px-6 py-4 border-t border-slate-100">
                            {{ $orders->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center py-14 px-6">
                        <p class="text-slate-600 text-sm mb-4">لم تقم بأي طلبات حتى الآن.</p>
                        <a href="/"
                            class="inline-flex items-center justify-center bg-brand-navy text-white hover:bg-brand-navy-light font-medium text-sm px-6 py-2.5 rounded-xl transition-colors">
                            تصفح المنتجات واطلب الآن
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
