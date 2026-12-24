<x-guest-layout title="تفعيل البريد الإلكتروني">
    <div class="mb-5">
        <h1 class="text-xl font-bold text-brand-navy">تفعيل البريد الإلكتروني</h1>
        <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
            شكراً لتسجيلك في متجر رِواء. قبل البدء، يرجى تفعيل بريدك الإلكتروني عبر الرابط المرسل إليك. إذا لم يصلك البريد، يمكنك طلب إرساله مجدداً.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div role="status" class="alert-pastel-success mb-5 font-medium">
            تم إرسال رابط تفعيل جديد إلى بريدك الإلكتروني المسجل.
        </div>
    @endif

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full sm:w-auto">
                {{ __('إعادة إرسال رابط التفعيل') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full sm:w-auto text-sm text-slate-600 hover:text-brand-navy font-medium underline underline-offset-4 py-2 transition-colors cursor-pointer">
                {{ __('تسجيل الخروج') }}
            </button>
        </form>
    </div>
</x-guest-layout>
