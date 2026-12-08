<x-layout title="سياسة الخصوصية | متجر رِواء">
    <div class="bg-brand-cream py-16">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto bg-brand-cream-light rounded-[3rem] shadow-2xl overflow-hidden border border-brand-gold/10 relative">
                <div class="absolute top-0 right-0 w-full h-2 bg-brand-gold"></div>
                <div class="bg-brand-navy py-12 px-10 text-center relative overflow-hidden">
                    <div class="absolute inset-0 opacity-10">
                        <svg class="w-full h-full" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
                            <path d="M0 0 L100 0 L100 100 L0 100 Z" fill="url(#honey-pattern)"></path>
                        </svg>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-black text-brand-gold relative z-10 px-4">سياسة الخصوصية</h1>
                    <p class="text-gray-400 mt-4 relative z-10 text-lg">نحن نهتم بخصوصيتك وبأمان بياناتك بكل فخر</p>
                </div>

                <div class="p-8 md:p-12 space-y-10 leading-relaxed text-gray-700 text-right" dir="rtl">
                    <section>
                        <h2 class="text-2xl font-black text-brand-navy border-r-4 border-brand-gold pr-4 mb-5">مقدمة</h2>
                        <p>في متجر <strong>رِواء</strong>، نقدّر ثقتكم بنا ونلتزم بحماية خصوصية بياناتكم الشخصية. توضح هذه السياسة كيفية جمعنا واستخدامنا وحمايتنا للمعلومات التي تقدمونها عند استخدام موقعنا.</p>
                    </section>

                    <section>
                        <h2 class="text-2xl font-black text-brand-navy border-r-4 border-brand-gold pr-4 mb-5">البيانات التي نجمعها</h2>
                        <ul class="list-disc list-inside space-y-2 pr-2">
                            <li><strong>المعلومات الشخصية:</strong> الاسم الكامل، ورقم الجوال.</li>
                            <li><strong>بيانات التوصيل:</strong> عنوان الشحن والمدينة لضمان وصول طلباتكم.</li>
                            <li><strong>بيانات الطلبات:</strong> تفاصيل المنتجات التي تم شراؤها وتاريخ الطلب.</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-2xl font-black text-brand-navy border-r-4 border-brand-gold pr-4 mb-5">كيفية استخدام البيانات</h2>
                        <p>نستخدم بياناتكم للأغراض التالية فقط:</p>
                        <ul class="list-disc list-inside space-y-2 pr-2 mt-3">
                            <li>معالجة وتنفيذ طلبات الشراء الخاصة بكم.</li>
                            <li>التواصل معكم بخصوص حالة الطلب أو أي استفسار.</li>
                            <li>توصيل المنتجات عبر شركات الشحن المتعاقد معها.</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-2xl font-black text-brand-navy border-r-4 border-brand-gold pr-4 mb-5">مشاركة البيانات</h2>
                        <div class="bg-brand-beige/30 p-8 rounded-3xl border border-brand-gold/5 relative overflow-hidden">
                             <div class="absolute top-0 right-0 w-1.5 h-full bg-brand-gold"></div>
                             <p class="relative z-10 text-brand-navy leading-relaxed"><strong>نحن لا نقوم ببيع أو تأجير بياناتكم لأي طرف ثالث.</strong> يتم مشاركة المعلومات الضرورية فقط (الاسم، الجوال، العنوان) مع شركات الشحن والخدمات اللوجستية لضمان إتمام عملية التوصيل بنجاح بكل فخر.</p>
                        </div>
                    </section>

                    <section>
                        <h2 class="text-2xl font-black text-brand-navy border-r-4 border-brand-gold pr-4 mb-5">أمان المعلومات</h2>
                        <p>نحرص على استخدام أفضل التقنيات والوسائل الأمنية لحماية بياناتكم من الوصول غير المصرح به أو الفقدان أو التعديل.</p>
                    </section>

                    <section>
                        <h2 class="text-2xl font-black text-brand-navy border-r-4 border-brand-gold pr-4 mb-5">التواصل معنا</h2>
                        <p>إذا كان لديكم أي استفسار حول سياسة الخصوصية، يرجى التواصل معنا عبر:</p>
                        @php
                            $settings = $storeSettings ?? app(\App\Services\StoreSettingsService::class);
                        @endphp
                        <div class="mt-8 bg-brand-navy rounded-3xl p-8 text-brand-gold inline-block shadow-[0_20px_50px_rgba(15,23,42,0.3)] border border-brand-gold/20">
                             <p class="font-bold flex items-center gap-3 mb-4 text-lg">
                                 <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                 البريد الإلكتروني: <a href="mailto:{{ $settings->email() }}" class="hover:underline">{{ $settings->email() }}</a>
                             </p>
                             <p class="font-bold flex items-center gap-3 mb-4 text-lg">
                                 <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                 الجوال: <a href="tel:{{ $settings->phone() }}" class="hover:underline" dir="ltr">{{ $settings->phone() }}</a>
                             </p>
                             <p class="font-bold flex items-center gap-3 text-lg">
                                 <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                 الواتساب: <a href="https://wa.me/{{ $settings->whatsappNumber() }}" target="_blank" rel="noopener noreferrer" class="hover:underline" dir="ltr">{{ $settings->whatsappNumber() }}</a>
                             </p>
                        </div>
                    </section>
                </div>
                
                <div class="bg-brand-beige/10 p-10 text-center border-t border-brand-gold/5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-brand-navy hover:bg-brand-gold text-brand-gold hover:text-brand-navy font-black py-4 px-10 rounded-xl transition-all duration-300 shadow-xl group">
                        <span>العودة للرئيسية</span>
                        <svg class="w-5 h-5 rotate-180 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout>
