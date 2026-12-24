<x-layout title="الرئيسية">

    @if (isset($isFiltered) && $isFiltered)
        {{-- ===== FILTERED / SEARCH / ALL PRODUCTS SECTION ===== --}}
        <section id="products" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" dir="rtl">

            {{-- Breadcrumbs --}}
            @if (request()->filled('category') || request()->filled('search') || request()->boolean('all'))
                <nav aria-label="مسار التصفح" class="mb-6 flex items-center gap-2 text-sm text-slate-600 flex-wrap">
                    <a href="{{ route('home') }}" class="hover:text-brand-gold-text transition-colors font-medium">الرئيسية</a>
                    <svg class="w-4 h-4 text-slate-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="text-brand-navy font-medium">
                        @if (request()->filled('search'))
                            نتائج البحث: "{{ request('search') }}"
                        @elseif (request()->filled('category'))
                            @php
                                $foundCat = collect($honeyCategories ?? [])->firstWhere('slug', request('category'));
                                $catName = $foundCat ? $foundCat->name : request('category');
                            @endphp
                            {{ $catName }}
                        @else
                            جميع المنتجات
                        @endif
                    </span>
                </nav>
            @endif

            {{-- Section Header --}}
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 pb-4 border-b border-slate-200/80">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy">
                        @if (request()->filled('search'))
                            نتائج البحث
                        @elseif (request()->filled('category'))
                            {{ $catName ?? 'المنتجات المختارة' }}
                        @else
                            جميع المنتجات
                        @endif
                    </h1>
                    <p class="text-slate-600 text-sm mt-1">
                        <span dir="ltr" class="inline-block whitespace-nowrap font-mono font-medium">{{ $products->total() }}</span>
                        منتج متاح
                    </p>
                </div>

                <a href="{{ route('home') }}"
                    class="inline-flex items-center justify-center gap-2 min-h-[40px] px-4 py-2 rounded-xl text-sm font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors w-full sm:w-auto">
                    <span>العودة للرئيسية</span>
                </a>
            </div>

            {{-- Products Grid --}}
            @if ($products->count())
                <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" :show-category="true" :eager="$loop->index < 4" heading-tag="h2" />
                    @endforeach
                </div>
            @else
                <div class="surface-card flex flex-col items-center justify-center text-center py-16 px-6 my-8">
                    <div class="w-16 h-16 bg-brand-cream border border-slate-200 rounded-2xl flex items-center justify-center mb-4 text-slate-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-brand-navy mb-2">لم يتم العثور على منتجات</h2>
                    <p class="text-slate-600 mb-6 text-sm max-w-md leading-relaxed">
                        لم نتمكن من العثور على أي منتجات تطابق بحثك الحالي. جرّب كلمات مختلفة أو استعرض جميع المنتجات.
                    </p>
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center justify-center gap-2 min-h-[44px] bg-brand-navy text-white hover:bg-brand-navy-light font-semibold text-sm px-6 py-2.5 rounded-xl transition-colors">
                        <span>إزالة الفلاتر وعرض الكل</span>
                    </a>
                </div>
            @endif

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $products->links() }}
            </div>
        </section>
    @else
        {{-- ===== CALM STOREFRONT INTRO & CATEGORY QUICK NAV ===== --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12 pb-2" dir="rtl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-8 border-b border-slate-200/80">
                <div class="max-w-2xl">
                    <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy leading-snug">
                        عسل بلدي طبيعي من أجود المناحل
                    </h1>
                    <p class="text-slate-600 text-sm sm:text-base mt-2 leading-relaxed">
                        مختارات نقية <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-sm">100%</span> تُعبأ بعناية وتصلك بجودة مضمونة، مع تأكيد الطلب والدفع مباشرة عبر الواتساب.
                    </p>
                </div>

                @if (isset($honeyCategories) && count($honeyCategories) > 0)
                    <div class="flex items-center gap-2 overflow-x-auto pb-1 -mx-1 px-1" role="navigation" aria-label="تصنيفات العسل">
                        @foreach ($honeyCategories->take(6) as $cat)
                            <a href="{{ url('/?category=' . $cat->slug) }}"
                                class="shrink-0 px-3.5 py-2 rounded-xl text-sm font-medium bg-white border border-slate-200 text-slate-700 hover:border-brand-gold-dark hover:text-brand-navy transition-colors">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- ===== NEW PRODUCTS SECTION ===== --}}
        @if (isset($newProductsActive) && $newProductsActive && $newProducts->count() > 0)
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-2" dir="rtl">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <h2 class="text-xl sm:text-2xl font-bold text-brand-navy">أحدث المنتجات</h2>
                    <a href="{{ route('home', ['all' => 1]) }}"
                        class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-gold-text hover:text-brand-navy transition-colors self-start sm:self-auto">
                        <span>عرض الكل</span>
                        <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach ($newProducts as $product)
                        <x-product-card :product="$product" :is-new="true" :show-category="true" :eager="$loop->index < 4" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- ===== CATEGORIES SHOWCASE SECTION ===== --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-12" dir="rtl">
            @foreach ($categoriesWithProducts as $category)
                <section>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-3 border-b border-slate-200/80">
                        <h2 class="text-xl sm:text-2xl font-bold text-brand-navy">{{ $category->name }}</h2>
                        <a href="{{ url('/?category=' . $category->slug) }}"
                            class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-gold-text hover:text-brand-navy transition-colors self-start sm:self-auto">
                            <span>عرض جميع منتجات {{ $category->name }}</span>
                            <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                        @foreach ($category->products->take(8) as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    @endif

</x-layout>
