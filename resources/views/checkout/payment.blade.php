<x-layout title="الدفع">
    <div class="max-w-md mx-auto px-4 py-12" dir="rtl">
        <h1 class="text-2xl font-bold text-brand-navy mb-6 text-center">بوابة الدفع الآمنة</h1>

        <div class="surface-card overflow-hidden">
            @if (session('error'))
                <div class="alert-pastel-error rounded-none border-x-0 border-t-0 text-center font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-brand-cream/70 px-6 py-5 border-b border-slate-200/80 space-y-2 text-sm">
                <div class="flex justify-between items-center">
                    <span class="text-slate-600">رقم الطلب</span>
                    <span dir="ltr" class="ltr-data font-bold text-brand-navy">#{{ $order->id }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-brand-navy font-semibold">المبلغ المطلوب</span>
                    <span class="inline-flex items-baseline gap-1 font-bold text-brand-navy">
                        <span dir="ltr" class="ltr-data text-lg">{{ number_format($order->total_amount, 2) }}</span>
                        <x-currency-symbol class="text-brand-gold-text" />
                    </span>
                </div>
            </div>

            <div class="p-6">
                <link rel="stylesheet" href="https://cdn.moyasar.com/mpf/1.14.0/moyasar.css">
                <div class="mysr-form"></div>

                <div class="text-center mt-6">
                    <a href="{{ route('dashboard') }}" class="text-sm text-slate-600 hover:text-brand-navy font-medium underline transition-colors">
                        إلغاء والعودة للوحة التحكم
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.moyasar.com/mpf/1.14.0/moyasar.js"></script>

    @if (str_contains($moyasarPublishableKey, 'pk_') && !str_contains($moyasarPublishableKey, '...'))
        <script>
            Moyasar.init({
                element: '.mysr-form',
                amount: {{ (int) round($order->total_amount * 100) }},
                currency: 'SAR',
                description: 'Order #{{ $order->id }}',
                publishable_api_key: @js($moyasarPublishableKey),
                callback_url: @js(route('checkout.callback', ['order_id' => $order->id])),
                methods: ['creditcard']
            });
        </script>
    @else
        <div class="max-w-md mx-auto px-4 mt-4" dir="rtl">
            <div class="alert-pastel-error text-center">
                <p class="font-semibold">تنبيه إعدادات الدفع</p>
                <p class="text-xs mt-1">بوابة الدفع الإلكتروني غير مفعلة حالياً.</p>
            </div>
        </div>
    @endif
</x-layout>
