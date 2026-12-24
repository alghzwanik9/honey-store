<x-layout title="الرئيسية">

    @if (isset($isFiltered) && $isFiltered)
        {{-- Filtered / Search Products Section --}}
        <section id="products" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" dir="rtl">

            @if (request('category') || request('search'))
                <nav aria-label="مسار التنقل" class="mb-6 flex items-center gap-2 text-sm text-slate-600">
                    <a href="{{ route('home') }}" class="text-brand-gold-text hover:text-brand-navy font-medium transition-colors">
                        الرئيسية
                    </a>
                    <span class="text-slate-400" aria-hidden="true">/</span>
                    <span class="text-brand-navy font-medium">
                        @if (request('search'))
                            نتائج البحث عن: "{{ request('search') }}"
                        @elseif (request('category'))
                            @php
                                $foundCat = collect($honeyCategories ?? [])->firstWhere('slug', request('category'));
                                $catName = $foundCat ? $foundCat->name : match (request('category')) {
                                    'offers' => 'العروض',
                                    'beeswax' => 'شمع العسل',
                                    default => request('category'),
                                };
                            @endphp
                            {{ $catName }}
                        @endif
                    </span>
                </nav>
            @endif

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 pb-4 border-b border-slate-200/80">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy">
                        @if (request('search'))
                            نتائج البحث
                        @elseif (request('category'))
                            {{ $catName ?? 'المنتجات المختارة' }}
                        @else
                            تشكيلة عسلنا الطبيعية
                        @endif
                    </h1>
                    <p class="text-slate-600 text-sm mt-1">
                        <span dir="ltr" class="ltr-data font-medium text-brand-navy">{{ $products->total() }}</span>
                        منتج متاح
                    </p>
                </div>

                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-gold-text hover:text-brand-navy transition-colors">
                    <span>العودة لجميع الأقسام</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            </div>

            @if ($products->count())
                <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
                    @foreach ($products as $index => $product)
                        <x-product-card :product="$product" :index="$index" heading-tag="h2" />
                    @endforeach
                </div>
            @else
                <div class="surface-card py-16 px-6 text-center max-w-xl mx-auto my-8" dir="rtl">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-brand-cream border border-slate-200/80 flex items-center justify-center mb-4 text-slate-500">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-brand-navy mb-2">لم يتم العثور على منتجات</h2>
                    <p class="text-slate-600 text-sm mb-6 leading-relaxed">
                        لم نتمكن من العثور على منتجات تطابق بحثك الحالي. جرّب كلمات مختلفة أو تصفح جميع المنتجات.
                    </p>
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center gap-2 bg-brand-navy hover:bg-brand-navy-light text-white font-medium text-sm px-6 py-2.5 rounded-xl transition-colors">
                        <span>إزالة الفلاتر وعرض الكل</span>
                    </a>
                </div>
            @endif

            <div class="mt-10">
                {{ $products->links() }}
            </div>
        </section>
    @else
        {{-- Calm Storefront Intro & Quick Category Filters --}}
        <section class="bg-white border-b border-slate-200/80" dir="rtl">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                    <div class="max-w-2xl space-y-2">
                        <p class="text-xs font-semibold text-brand-gold-text tracking-wide">
                            متجر رِواء للعسل البلدي الطبيعي
                        </p>
                        <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy leading-snug">
                            أعسال بلدية طبيعية منتقاة بعناية من أجود المناحل
                        </h1>
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            اطلب بكل سهولة وأكّد طلبك مباشرة عبر واتساب لتنسيق التوصيل السريع.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="/?search="
                            class="px-4 py-2 rounded-xl text-sm font-medium bg-brand-navy text-white hover:bg-brand-navy-light transition-colors">
                            كل المنتجات
                        </a>
                        <a href="/?category=offers"
                            class="px-4 py-2 rounded-xl text-sm font-medium bg-brand-cream text-brand-gold-text border border-brand-gold/30 hover:bg-brand-beige transition-colors">
                            العروض
                        </a>
                        @if (isset($honeyCategories))
                            @foreach ($honeyCategories->take(5) as $cat)
                                <a href="/?category={{ $cat->slug }}"
                                    class="px-4 py-2 rounded-xl text-sm font-medium bg-white text-slate-700 border border-slate-200 hover:border-brand-gold/50 hover:text-brand-navy transition-colors">
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- New Products Section --}}
        @if (isset($newProductsActive) && $newProductsActive && $newProducts->count() > 0)
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-4" dir="rtl">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-3 border-b border-slate-200/80">
                    <h2 class="text-xl sm:text-2xl font-bold text-brand-navy">أحدث المنتجات</h2>
                    <a href="/?search="
                        class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-gold-text hover:text-brand-navy transition-colors">
                        <span>عرض كل المنتجات</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach ($newProducts as $index => $product)
                        <x-product-card :product="$product" :index="$index" badge-text="جديد" heading-tag="h3" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Categories Showcase Section --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12" dir="rtl">
            @foreach ($categoriesWithProducts as $category)
                <section>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-3 border-b border-slate-200/80">
                        <h2 class="text-xl sm:text-2xl font-bold text-brand-navy">{{ $category->name }}</h2>
                        <a href="{{ url('/?category=' . $category->slug) }}"
                            class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-gold-text hover:text-brand-navy transition-colors">
                            <span>عرض جميع منتجات {{ $category->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                        @foreach ($category->products->take(8) as $index => $product)
                            <x-product-card :product="$product" :index="$index" :show-category="false" heading-tag="h3" />
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    @endif

</x-layout>
