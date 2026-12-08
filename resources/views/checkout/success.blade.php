<x-layout title="تم الطلب بنجاح">
    <div class="container mx-auto px-4 py-20" dir="rtl">
        <div class="max-w-2xl mx-auto bg-brand-navy-light rounded-[3rem] shadow-2xl overflow-hidden text-center p-8 md:p-16 border border-brand-gold/10 relative">
            <div class="absolute top-0 right-0 w-full h-2 bg-gradient-to-l from-brand-gold via-brand-gold-light to-brand-gold"></div>
            <div class="mb-10 flex flex-col items-center justify-center">
                <div class="transition-all duration-500 hover:scale-105">
                    <img src="/images/logo.png" class="h-20 md:h-28 w-auto object-contain filter drop-shadow-[0_0_15px_rgba(194,155,64,0.3)]" alt="متجر رِواء">
                </div>
            </div>

            <h1 class="text-4xl md:text-5xl font-black text-white mb-6 tracking-tight">تهانينا! تم الطلب بنجاح</h1>
            <p class="text-xl text-gray-200 mb-10 leading-relaxed font-bold">نشكرك على ثقتك في متجر رِواء. طلبك قيد التجهيز الآن بكل فخر.</p>

            <div class="bg-brand-navy rounded-3xl p-8 md:p-10 mb-10 text-right border border-gray-800 shadow-inner relative overflow-hidden">
                <div class="absolute top-0 right-0 w-1.5 h-full bg-brand-gold"></div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-gray-400">رقم الطلب:</span>
                    <span class="font-bold text-gray-200 text-lg">#{{ $order->id }}</span>
                </div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-gray-400 font-medium">طريقة الطلب:</span>
                    <span class="font-bold text-gray-200">{{ $order->payment_method_label }}</span>
                </div>
                <div class="flex justify-between items-center mb-3">
                    <span class="text-gray-400 font-medium">حالة الدفع:</span>
                    <span class="font-bold {{ $order->payment_status === 'paid' ? 'text-emerald-400' : 'text-brand-gold' }}">
                        {{ $order->payment_status === 'paid' ? 'مدفوع بنجاح' : 'بانتظار التأكيد عبر واتساب' }}
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-400 font-bold">الإجمالي النهائي:</span>
                    <span class="font-black text-white text-3xl flex items-center gap-2">
                        <span class="text-brand-gold tabular-nums">{{ number_format($order->total_amount, 2) }}</span>
                        <x-currency-symbol class="text-brand-gold" />
                    </span>
                </div>
            </div>

            @if (isset($whatsappUrl) || isset($whatsappSummary))
                <div class="mb-8 space-y-4" x-data="{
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
                                class="inline-flex items-center justify-center gap-3 bg-emerald-600 hover:bg-emerald-500 text-white font-black py-4 px-8 rounded-xl shadow-xl transition-all duration-300">
                                <span>إرسال وتأكيد الطلب عبر واتساب</span>
                            </a>
                        @endisset

                        @isset($whatsappSummary)
                            <button type="button" @click="copySummary()"
                                class="inline-flex items-center justify-center gap-2 bg-brand-navy border border-brand-gold/30 hover:border-brand-gold text-brand-gold font-black py-4 px-6 rounded-xl shadow-lg transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                <span x-show="!copied">نسخ تفاصيل الطلب</span>
                                <span x-show="copied" x-cloak class="text-emerald-400">تم النسخ بنجاح</span>
                            </button>
                        @endisset
                    </div>

                    @isset($whatsappSummary)
                        <div class="bg-brand-navy/80 border border-brand-gold/15 rounded-2xl p-4 text-right">
                            <p class="text-xs text-gray-400 font-bold mb-2">ملخص رسالة الطلب:</p>
                            <textarea x-ref="summaryText" readonly rows="5"
                                class="w-full bg-transparent border-0 text-gray-200 text-xs leading-relaxed resize-none focus:ring-0 p-0">{{ $whatsappSummary }}</textarea>
                        </div>
                    @endisset
                </div>
            @endif

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}"
                    class="bg-brand-navy text-brand-gold hover:bg-brand-gold hover:text-brand-navy font-black py-4 px-10 rounded-xl shadow-xl transition-all duration-300">
                    العودة للرئيسية
                </a>
                @auth
                    <a href="{{ route('orders.index') }}"
                        class="bg-white border-2 border-brand-gold/20 text-brand-navy hover:border-brand-gold font-black py-4 px-10 rounded-xl transition-all duration-300">
                        عرض طلباتي
                    </a>
                @endauth
            </div>

            @auth
                @if ($order->payment_status === 'paid' && ((int) $order->user_id === Auth::id() || (bool) (Auth::user()->getAttributes()['is_admin'] ?? false)))
                    <div class="mt-6 border-t border-brand-gold/10 pt-6">
                        <a href="{{ route('orders.invoice', $order) }}"
                            class="inline-flex items-center gap-2 bg-green-50 text-green-700 border border-green-200 font-bold py-3 px-8 rounded-lg hover:bg-green-100 transition duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            تحميل الفاتورة PDF
                        </a>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</x-layout>
