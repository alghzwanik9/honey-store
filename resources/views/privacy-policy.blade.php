<x-layout title="سياسة الخصوصية | متجر رِواء">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14" dir="rtl">
        <article class="surface-card overflow-hidden">
            <header class="bg-brand-navy py-10 px-6 sm:px-10 text-center">
                <h1 class="text-2xl sm:text-3xl font-bold text-white">سياسة الخصوصية</h1>
                <p class="text-slate-300 mt-2 text-sm sm:text-base">نلتزم بحماية خصوصيتك وأمان بياناتك في متجر رِواء</p>
            </header>

            <div class="p-6 sm:p-10 space-y-8 text-sm sm:text-base leading-relaxed text-slate-700 text-start">
                <section class="space-y-2.5">
                    <h2 class="text-lg font-bold text-brand-navy border-s-4 border-brand-gold ps-3">مقدمة</h2>
                    <p>في متجر <strong class="text-brand-navy">رِواء</strong>، نقدّر ثقتكم بنا ونلتزم بحماية خصوصية بياناتكم الشخصية. توضح هذه السياسة كيفية جمعنا واستخدامنا وحمايتنا للمعلومات التي تقدمونها عند استخدام موقعنا.</p>
                </section>

                <section class="space-y-2.5">
                    <h2 class="text-lg font-bold text-brand-navy border-s-4 border-brand-gold ps-3">البيانات التي نجمعها</h2>
                    <ul class="list-disc list-inside space-y-2">
                        <li><strong class="text-brand-navy">المعلومات الشخصية:</strong> الاسم الكامل، ورقم الجوال.</li>
                        <li><strong class="text-brand-navy">بيانات التوصيل:</strong> عنوان الشحن والمدينة لضمان وصول طلباتكم.</li>
                        <li><strong class="text-brand-navy">بيانات الطلبات:</strong> تفاصيل المنتجات التي تم طلبها وتاريخ الطلب.</li>
                    </ul>
                </section>

                <section class="space-y-2.5">
                    <h2 class="text-lg font-bold text-brand-navy border-s-4 border-brand-gold ps-3">كيفية استخدام البيانات</h2>
                    <p>نستخدم بياناتكم للأغراض التالية فقط:</p>
                    <ul class="list-disc list-inside space-y-2">
                        <li>معالجة وتنفيذ طلبات الشراء الخاصة بكم.</li>
                        <li>التواصل معكم عبر واتساب أو الهاتف بخصوص حالة الطلب أو أي استفسار.</li>
                        <li>توصيل المنتجات عبر شركات الشحن أو مناديب التوصيل المعتمدين.</li>
                    </ul>
                </section>

                <section class="space-y-2.5">
                    <h2 class="text-lg font-bold text-brand-navy border-s-4 border-brand-gold ps-3">مشاركة البيانات</h2>
                    <div class="bg-brand-cream/80 p-5 rounded-xl border border-slate-200/80 text-brand-navy">
                        <p><strong>نحن لا نقوم ببيع أو تأجير بياناتكم لأي طرف ثالث.</strong> تتم مشاركة المعلومات الضرورية فقط (الاسم، الجوال، العنوان) مع جهات التوصيل والشحن لضمان وصول طلبكم بنجاح.</p>
                    </div>
                </section>

                <section class="space-y-2.5">
                    <h2 class="text-lg font-bold text-brand-navy border-s-4 border-brand-gold ps-3">أمان المعلومات</h2>
                    <p>نحرص على استخدام أفضل الممارسات والوسائل الأمنية لحماية بياناتكم من الوصول غير المصرح به أو الفقدان أو التعديل.</p>
                </section>

                <section class="space-y-3">
                    <h2 class="text-lg font-bold text-brand-navy border-s-4 border-brand-gold ps-3">التواصل معنا</h2>
                    <p>إذا كان لديكم أي استفسار حول سياسة الخصوصية، يمكنكم التواصل معنا مباشرة عبر:</p>
                    @php
                        $settings = $storeSettings ?? app(\App\Services\StoreSettingsService::class);
                    @endphp
                    <div class="bg-brand-navy rounded-xl p-6 text-slate-200 space-y-3 text-sm">
                        <p class="flex flex-wrap items-center gap-2">
                            <span class="font-medium text-brand-gold-light">البريد الإلكتروني:</span>
                            <a href="mailto:{{ $settings->email() }}" dir="ltr" class="ltr-data text-white hover:text-brand-gold-light hover:underline">
                                {{ $settings->email() }}
                            </a>
                        </p>
                        <p class="flex flex-wrap items-center gap-2">
                            <span class="font-medium text-brand-gold-light">الجوال:</span>
                            <a href="tel:{{ $settings->phone() }}" dir="ltr" class="ltr-data text-white hover:text-brand-gold-light hover:underline">
                                {{ $settings->phone() }}
                            </a>
                        </p>
                        <p class="flex flex-wrap items-center gap-2">
                            <span class="font-medium text-brand-gold-light">الواتساب:</span>
                            <a href="https://wa.me/{{ $settings->whatsappNumber() }}" target="_blank" rel="noopener noreferrer" dir="ltr" class="ltr-data text-white hover:text-brand-gold-light hover:underline">
                                {{ $settings->whatsappNumber() }}
                            </a>
                        </p>
                    </div>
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
