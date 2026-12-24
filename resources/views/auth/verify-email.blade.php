<x-guest-layout title="تفعيل البريد الإلكتروني">
    <h1 class="text-xl font-bold text-white mb-2">تفعيل البريد الإلكتروني</h1>
    <p class="mb-6 text-sm text-slate-300 leading-relaxed">
        شكراً لتسجيلك في متجر رِواء. قبل البدء، يرجى تفعيل بريدك الإلكتروني عبر الرابط الذي أرسلناه إليك. إذا لم يصلك، يمكنك طلب إعادة الإرسال.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div role="status" class="mb-6 rounded-xl px-4 py-3 text-sm bg-emerald-500/15 border border-emerald-400/30 text-emerald-100">
            تم إرسال رابط تفعيل جديد إلى بريدك الإلكتروني.
        </div>
    @endif

    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto flex-1">
            @csrf
            <button type="submit"
                class="w-full min-h-[44px] px-4 bg-brand-gold text-brand-navy hover:bg-brand-gold-light font-semibold text-sm rounded-xl transition-colors">
                إعادة إرسال رابط التفعيل
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="text-sm text-slate-300 hover:text-white underline underline-offset-4 px-2 py-2 transition-colors">
                تسجيل الخروج
            </button>
        </form>
    </div>
</x-guest-layout>
