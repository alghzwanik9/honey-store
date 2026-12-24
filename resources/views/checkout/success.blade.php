<x-layout title="تم الطلب بنجاح">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14" dir="rtl">
        <div class="surface-card p-6 sm:p-10 space-y-8 text-center">

            {{-- Success Header --}}
            <div class="space-y-3">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 border border-emerald-200/80 flex items-center justify-center text-emerald-700">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy">تم استلام طلبك بنجاح</h1>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-md mx-auto">
                    شكراً لثقتك في متجر رِواء. أرسل ملخص الطلب عبر واتساب لإتمام التأكيد وتنسيق التوصيل.
                </p>
            </div>

            {{-- Order Summary Card --}}
            <div class="bg-brand-cream/70 rounded-xl p-5 sm:p-6 text-start border border-slate-200/80 space-y-3 text-sm">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-slate-600">رقم الطلب</span>
                    <span dir="ltr" class="ltr-data font-bold text-brand-navy text-base">#{{ $order->id }}</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span class="text-slate-600">طريقة الطلب</span>
                    <span class="font-medium text-brand-navy">{{ $order->payment_method_label }}</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span class="text-slate-600">حالة الدفع</span>
                    @if ($order->payment_status === 'paid')
                        <span class="badge-soft-emerald">مدفوع بنجاح</span>
                    @else
                        <span class="badge-soft-amber">بانتظار التأكيد عبر واتساب</span>
                    @endif
                </div>
                <div class="flex items-center justify-between gap-4 pt-3 border-t border-slate-200/80">
                    <span class="font-semibold text-brand-navy">الإجمالي النهائي</span>
                    <span class="inline-flex items-baseline gap-1 font-bold text-brand-navy">
                        <span dir="ltr" class="ltr-data text-2xl">{{ number_format($order->total_amount, 2) }}</span>
                        <x-currency-symbol class="text-brand-gold-text" />
                    </span>
                </div>
            </div>

            {{-- WhatsApp Actions --}}
            @if (isset($whatsappUrl) || isset($whatsappSummary))
                <div class="space-y-4" x-data="{
                    copied: false,
                    copySummary() {
                        if (!this.$refs.summaryText) return;
                        const text = this.$refs.summaryText.value;
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(text).then(() => {
                                this.copied = true;
                                setTimeout(() => this.copied = false, 2500);
                            });
                        } else {
                            this.$refs.summaryText.select();
                            document.execCommand('copy');
                            this.copied = true;
                            setTimeout(() => this.copied = false, 2500);
                        }
                    }
                }">
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        @isset($whatsappUrl)
                            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 px-6 rounded-xl transition-colors text-sm sm:text-base">
                                <span>إرسال وتأكيد الطلب عبر واتساب</span>
                            </a>
                        @endisset

                        @isset($whatsappSummary)
                            <button type="button" @click="copySummary()"
                                class="inline-flex items-center justify-center gap-2 bg-white border border-slate-300 hover:bg-brand-cream text-brand-navy font-medium py-3 px-5 rounded-xl transition-colors text-sm cursor-pointer">
                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                <span x-show="!copied">نسخ تفاصيل الطلب</span>
                                <span x-show="copied" x-cloak class="text-emerald-700">تم النسخ بنجاح</span>
                            </button>
                        @endisset
                    </div>

                    @isset($whatsappSummary)
                        <div class="bg-brand-cream/60 border border-slate-200/80 rounded-xl p-4 text-start">
                            <p class="text-xs font-medium text-slate-600 mb-2">ملخص رسالة الطلب</p>
                            <textarea x-ref="summaryText" readonly rows="5"
                                class="w-full bg-transparent border-0 text-brand-navy text-xs leading-relaxed resize-none focus:ring-0 p-0">{{ $whatsappSummary }}</textarea>
                        </div>
                    @endisset
                </div>
            @endif

            {{-- Navigation Actions --}}
            <div class="flex flex-col sm:flex-row gap-3 justify-center pt-2">
                <a href="{{ route('home') }}"
                    class="bg-brand-navy text-white hover:bg-brand-navy-light font-medium py-2.5 px-6 rounded-xl transition-colors text-sm">
                    العودة للرئيسية
                </a>
                @auth
                    <a href="{{ route('orders.index') }}"
                        class="bg-white border border-slate-300 text-brand-navy hover:bg-brand-cream font-medium py-2.5 px-6 rounded-xl transition-colors text-sm">
                        عرض طلباتي
                    </a>
                @endauth
            </div>

            @auth
                @if ($order->payment_status === 'paid' && ((int) $order->user_id === Auth::id() || (bool) (Auth::user()->getAttributes()['is_admin'] ?? false)))
                    <div class="pt-4 border-t border-slate-100">
                        <a href="{{ route('orders.invoice', $order) }}"
                            class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-800 border border-emerald-200/80 font-medium py-2.5 px-6 rounded-xl hover:bg-emerald-100 transition-colors text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>تحميل الفاتورة PDF</span>
                        </a>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</x-layout>
