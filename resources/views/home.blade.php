<x-layout title="الرئيسية">

    @if (isset($isFiltered) && $isFiltered)
        {{-- ===== PRODUCTS SECTION ===== --}}
        <section id="products" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14" dir="rtl">

            {{-- Page Header when search/filter active --}}
            @if (request('category') || request('search'))
                <div class="mb-6 flex items-center gap-3">
                    <a href="{{ route('home') }}"
                        class="text-brand-gold hover:text-brand-gold-dark font-medium flex items-center gap-1 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        الرئيسية
                    </a>
                    <span class="text-gray-300">/</span>
                    <span class="text-gray-600 font-semibold text-sm">
                        @if (request('search'))
                            نتائج البحث عن: "{{ request('search') }}"
                        @elseif(request('category'))
                            @php
                                $foundCat = collect($honeyCategories ?? [])->firstWhere('slug', request('category'));
                                $catName = $foundCat ? $foundCat->name : request('category');
                            @endphp
                            تصفية: {{ $catName }}
                        @endif
                    </span>
                </div>
            @endif

            {{-- Section Title --}}
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 leading-relaxed">
                        @if (request('search'))
                            نتائج البحث
                        @elseif(request('category'))
                            المنتجات المختارة
                        @else
                            تشكيلة عسلنا الفاخرة
                        @endif
                    </h2>
                    <p class="text-gray-400 text-sm mt-2 font-medium">{{ $products->total() }} منتج متاح</p>
                </div>

                {{-- Sort / View toggle placeholder --}}
                <div class="hidden md:flex items-center gap-2 text-sm text-gray-500">
                    <svg class="w-4 h-4 text-brand-gold" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12l-4-4 1.41-1.41L9 9.17l4.59-4.58L15 6l-6 6z" />
                    </svg>
                    جودة مضمونة
                </div>
            </div>

            {{-- Products Grid --}}
            @if ($products->count())
                <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5 md:gap-7">
                    @foreach ($products as $index => $product)
                        <x-product-card :product="$product" :index="$index" />
                    @endforeach
                </div>
            @else
                {{-- حالة عدم وجود منتجات --}}
                <div class="flex flex-col items-center justify-center text-center py-20 md:py-32 my-10 bg-brand-cream-light rounded-[3rem] border border-brand-gold/10 shadow-sm"
                    dir="rtl">
                    <div
                        class="bg-white w-24 h-24 rounded-full flex items-center justify-center shadow-md mb-6 border border-gray-100">
                        <span class="text-5xl">🔍</span>
                    </div>
                    <h3 class="text-2xl font-bold text-brand-navy mb-4 leading-relaxed">لم يتم العثور على منتجات</h3>
                    <p class="text-gray-500 mb-8 text-base max-w-md mx-auto leading-relaxed">عذراً، لم نتمكن من العثور
                        على أي منتجات تطابق بحثك الحالي. جرب استخدام كلمات مختلفة أو عرض جميع المنتجات.</p>
                    <a href="{{ route('home') }}"
                        class="group inline-flex items-center gap-2 bg-brand-navy hover:bg-brand-gold text-brand-gold hover:text-brand-navy font-semibold text-base px-8 py-4 rounded-xl transition-all duration-300 shadow-xl hover:-translate-y-1">
                        <span>إزالة الفلاتر وعرض الكل</span>
                        <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </a>
                </div>
            @endif

            {{-- Pagination --}}
            <div class="mt-12">
                {{ $products->links() }}
            </div>

        </section>
    @else
        {{-- ===== NEW PRODUCTS SECTION ===== --}}
        @if (isset($newProductsActive) && $newProductsActive && $newProducts->count() > 0)
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-4" dir="rtl">
                <div class="mb-8">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-3 border-b-2 border-brand-gold/10">
                        <h2
                            class="text-2xl md:text-3xl font-black text-brand-navy border-r-4 border-brand-gold pr-3 relative group">
                            أحدث المنتجات ✨
                            <span
                                class="absolute bottom-0 right-0 w-0 h-0.5 bg-brand-gold transition-all duration-300 group-hover:w-full"></span>
                        </h2>
                        <a href="/?search="
                            class="group flex items-center justify-center gap-2 text-sm md:text-sm font-semibold text-brand-gold hover:text-brand-navy transition-colors bg-brand-gold/5 hover:bg-brand-gold/10 px-5 py-2.5 rounded-full border border-brand-gold/20 shadow-sm w-full sm:w-auto">
                            <span>عرض كل المنتجات</span>
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4 transform pt-0.5 group-hover:-translate-x-1.5 transition-transform"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 md:gap-6 lg:gap-7">
                        @foreach ($newProducts as $index => $product)
                            <x-product-card :product="$product" :index="$index" badge-text="جديد" />
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- ===== CATEGORIES SHOWCASE SECTION ===== --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14" dir="rtl">
            @foreach ($categoriesWithProducts as $category)
                <div class="mb-16 last:mb-0">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-3 border-b-2 border-brand-gold/10">
                        <h2
                            class="text-2xl md:text-3xl font-black text-brand-navy border-r-4 border-brand-gold pr-3 relative group">
                            {{ $category->name }}
                            <span
                                class="absolute bottom-0 right-0 w-0 h-0.5 bg-brand-gold transition-all duration-300 group-hover:w-full"></span>
                        </h2>
                        <a href="{{ url('/?category=' . $category->slug) }}"
                            class="group flex items-center justify-center gap-2 text-sm md:text-sm font-semibold text-brand-gold hover:text-brand-navy transition-colors bg-brand-gold/5 hover:bg-brand-gold/10 px-5 py-2.5 rounded-full border border-brand-gold/20 shadow-sm w-full sm:w-auto">
                            <span>عرض جميع منتجات {{ $category->name }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4 transform pt-0.5 group-hover:-translate-x-1.5 transition-transform"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 md:gap-6 lg:gap-7">
                        @foreach ($category->products->take(8) as $index => $product)
                            <x-product-card :product="$product" :index="$index" :show-category="false" />
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</x-layout>
