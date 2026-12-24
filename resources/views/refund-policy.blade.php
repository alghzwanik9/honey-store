<x-layout title="سياسة الاستبدال والاسترجاع | متجر رِواء">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14" dir="rtl">
        <article class="surface-card overflow-hidden">
            <header class="bg-brand-navy py-10 px-6 sm:px-10 text-center">
                <h1 class="text-2xl sm:text-3xl font-bold text-white">سياسة الاستبدال والاسترجاع</h1>
                <p class="text-slate-300 mt-2 text-sm sm:text-base">رضاكم هو غايتنا وجودة منتجاتنا هي أساس ثقتكم</p>
            </header>

            <div class="p-6 sm:p-10 space-y-8 text-sm sm:text-base leading-relaxed text-slate-700 text-start">
                <section class="space-y-2.5">
                    <h2 class="text-lg font-bold text-brand-navy border-s-4 border-brand-gold ps-3">طبيعة المنتج</h2>
                    <p>نظراً لأن منتجاتنا هي منتجات غذائية طبيعية (عسل نحل ومشتقاته)، وحرصاً على الصحة العامة وسلامة عملائنا، فإننا نتبع معايير واضحة ودقيقة في الاستبدال والاسترجاع.</p>
                </section>

                <section class="space-y-3">
                    <h2 class="text-lg font-bold text-brand-navy border-s-4 border-brand-gold ps-3">حالات الاسترجاع المسموحة</h2>
                    <div class="alert-pastel-error p-5 space-y-2.5">
                        <p class="font-semibold text-rose-900">يتم استبدال أو استرجاع المنتج في الحالات التالية فقط:</p>
                        <ul class="list-disc list-inside space-y-1.5 text-rose-900">
                            <li>وصول المنتج تالفاً أو مكسوراً نتيجة عملية الشحن.</li>
                            <li>وجود خطأ في نوع المنتج المسلم (استلام منتج مختلف عن المطلوب).</li>
                            <li>وجود عيب واضح في جودة المنتج أو اختلافه عن المواصفات المذكورة.</li>
                        </ul>
                    </div>
                </section>

                <section class="space-y-2.5">
                    <h2 class="text-lg font-bold text-brand-navy border-s-4 border-brand-gold ps-3">شروط وفترة الإبلاغ</h2>
                    <ul class="list-disc list-inside space-y-2">
                        <li>يجب الإبلاغ عن أي مشكلة خلال <strong class="text-brand-navy">3 أيام عمل</strong> كحد أقصى من تاريخ استلام الطلب.</li>
                        <li>يجب أن يكون المنتج بحالته الأصلية ولم يتم فتحه أو استخدامه (إلا في حال وجود عيب في الجودة).</li>
                        <li>يُشترط توفير صورة واضحة توضح التلف أو الخطأ في الطلب.</li>
                    </ul>
                </section>

                <section class="space-y-2.5">
                    <h2 class="text-lg font-bold text-brand-navy border-s-4 border-brand-gold ps-3">إجراءات الاسترجاع</h2>
                    <p>عند ثبوت أحقية العميل في الاسترجاع أو الاستبدال:</p>
                    <ol class="list-decimal list-inside space-y-2">
                        <li>التواصل معنا عبر واتساب أو وسائل التواصل المعتمدة.</li>
                        <li>نتحمل كافة تكاليف الشحن في حال كان الخطأ من طرفنا أو كان المنتج تالفاً.</li>
                        <li>يتم تحويل المبلغ المسترد إلى حساب العميل خلال 7 إلى 14 يوم عمل بعد استلام المنتج وفحصه.</li>
                    </ol>
                </section>
            </div>

            <footer class="bg-brand-cream/50 px-6 py-5 text-center border-t border-slate-200/80">
                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-2 bg-brand-navy hover:bg-brand-navy-light text-white font-medium py-2.5 px-6 rounded-xl transition-colors text-sm">
                    <span>العودة للرئيسية</span>
                </a>
            </footer>
        </article>
    </div>
</x-layout>
