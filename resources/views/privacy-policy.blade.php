<x-layout title="سياسة الخصوصية">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-10 sm:py-14" dir="rtl">
        <article class="surface-card overflow-hidden">
            <header class="bg-brand-navy px-6 py-10 sm:px-10 text-start border-b border-white/10">
                <h1 class="text-2xl sm:text-3xl font-bold text-white">سياسة الخصوصية</h1>
                <p class="text-slate-300 mt-2 text-sm sm:text-base">نلتزم بحماية خصوصيتك وأمان بياناتك الشخصية.</p>
            </header>

            <div class="p-6 sm:p-10 space-y-8 text-sm sm:text-base leading-relaxed text-slate-700">
                <section>
                    <h2 class="text-lg font-semibold text-brand-navy mb-3 pb-2 border-b border-slate-100">مقدمة</h2>
                    <p>في متجر <strong>رِواء</strong>، نقدّر ثقتكم بنا ونلتزم بحماية خصوصية بياناتكم الشخصية. توضح هذه السياسة كيفية جمعنا واستخدامنا وحمايتنا للمعلومات التي تقدمونها عند استخدام موقعنا.</p>
                </section>

                <section>
                    <h2 class="text-lg font-semibold text-brand-navy mb-3 pb-2 border-b border-slate-100">البيانات التي نجمعها</h2>
                    <ul class="list-disc list-inside space-y-2">
                        <li><strong>المعلومات الشخصية:</strong> الاسم الكامل، ورقم الجوال.</li>
                        <li><strong>بيانات التوصيل:</strong> عنوان الشحن والمدينة لضمان وصول طلباتكم.</li>
                        <li><strong>بيانات الطلبات:</strong> تفاصيل المنتجات التي تم شراؤها وتاريخ الطلب.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-lg font-semibold text-brand-navy mb-3 pb-2 border-b border-slate-100">كيفية استخدام البيانات</h2>
                    <p class="mb-2">نستخدم بياناتكم للأغراض التالية فقط:</p>
                    <ul class="list-disc list-inside space-y-2">
                        <li>معالجة وتنفيذ طلبات الشراء الخاصة بكم.</li>
                        <li>التواصل معكم بخصوص حالة الطلب أو أي استفسار.</li>
                        <li>توصيل المنتجات عبر شركات الشحن المتعاقد معها.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-lg font-semibold text-brand-navy mb-3 pb-2 border-b border-slate-100">مشاركة البيانات</h2>
                    <div class="bg-brand-cream p-5 rounded-xl border border-slate-200/80">
                        <p class="text-slate-800"><strong>نحن لا نقوم ببيع أو تأجير بياناتكم لأي طرف ثالث.</strong> يتم مشاركة المعلومات الضرورية فقط (الاسم، الجوال، العنوان) مع شركات الشحن والخدمات اللوجستية لإتمام عملية التوصيل بنجاح.</p>
                    </div>
                </section>

                <section>
                    <h2 class="text-lg font-semibold text-brand-navy mb-3 pb-2 border-b border-slate-100">أمان المعلومات</h2>
                    <p>نحرص على استخدام أفضل التقنيات والوسائل الأمنية لحماية بياناتكم من الوصول غير المصرح به أو الفقدان أو التعديل.</p>
                </section>

                <section>
                    <h2 class="text-lg font-semibold text-brand-navy mb-3 pb-2 border-b border-slate-100">التواصل معنا</h2>
                    <p class="mb-4">إذا كان لديكم أي استفسار حول سياسة الخصوصية، يرجى التواصل معنا عبر:</p>
                    <div class="bg-brand-cream rounded-xl p-5 border border-slate-200/80 space-y-2.5 text-sm">
                        <p class="flex items-center gap-2 text-brand-navy">
                            <span class="text-slate-600">البريد الإلكتروني:</span>
                            <a href="mailto:info@riwaa.store" class="font-medium hover:text-brand-gold-text transition-colors">
                                <span dir="ltr" class="inline-block whitespace-nowrap font-mono">info@riwaa.store</span>
                            </a>
                        </p>
                        <p class="flex items-center gap-2 text-brand-navy">
                            <span class="text-slate-600">الواتساب:</span>
                            <a href="https://wa.me/{{ $storeWhatsappNumber ?? '966500000000' }}" target="_blank" rel="noopener noreferrer" class="font-medium hover:text-brand-gold-text transition-colors">
                                <span dir="ltr" class="inline-block whitespace-nowrap font-mono">{{ $storeWhatsappDisplay ?? '0500000000' }}</span>
                            </a>
                        </p>
                    </div>
                </section>
            </div>

            <div class="px-6 py-6 sm:px-10 bg-slate-50 border-t border-slate-100 text-start">
                <a href="{{ route('home') }}"
                    class="inline-flex items-center justify-center min-h-[44px] px-6 bg-brand-navy text-white hover:bg-brand-navy-light font-medium text-sm rounded-xl transition-colors">
                    العودة للرئيسية
                </a>
            </div>
        </article>
    </div>
</x-layout>
