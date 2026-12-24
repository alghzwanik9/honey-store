<x-layout title="إتمام الطلب">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" dir="rtl">

        {{-- Compact 3-Step Flow Indicator --}}
        <ol class="flex items-center justify-center gap-2 sm:gap-4 mb-8 text-xs sm:text-sm" aria-label="خطوات الطلب">
            <li class="flex items-center gap-1.5 text-emerald-700 font-medium">
                <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 inline-flex items-center justify-center font-mono text-xs">1</span>
                <span>السلة</span>
            </li>
            <li class="w-6 sm:w-10 h-px bg-slate-300" aria-hidden="true"></li>
            <li class="flex items-center gap-1.5 text-brand-navy font-semibold">
                <span class="w-6 h-6 rounded-full bg-brand-navy text-white inline-flex items-center justify-center font-mono text-xs">2</span>
                <span>بيانات التوصيل</span>
            </li>
            <li class="w-6 sm:w-10 h-px bg-slate-300" aria-hidden="true"></li>
            <li class="flex items-center gap-1.5 text-slate-500">
                <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 inline-flex items-center justify-center font-mono text-xs">3</span>
                <span>تأكيد واتساب</span>
            </li>
        </ol>

        <div class="surface-card p-6 sm:p-8 space-y-8">
            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                <div>
                    <h1 class="text-2xl font-bold text-brand-navy">
                        @auth
                            أهلاً بك، {{ Auth::user()->name }}
                        @else
                            أهلاً بك في متجر رِواء
                        @endauth
                    </h1>
                    <p class="text-sm text-slate-600 mt-1">أدخل بيانات التوصيل لتسجيل طلبك وتأكيده عبر واتساب.</p>
                </div>

                <div class="bg-brand-cream px-5 py-3 rounded-xl border border-slate-200/80 flex items-center justify-between sm:justify-end gap-4 shrink-0">
                    <span class="text-xs font-medium text-slate-600">الإجمالي النهائي</span>
                    <span class="inline-flex items-baseline gap-1 text-brand-navy font-bold">
                        <span dir="ltr" class="ltr-data text-xl">{{ number_format($total) }}</span>
                        <x-currency-symbol class="text-brand-gold-text" />
                    </span>
                </div>
            </div>

            {{-- Checkout Form --}}
            <form action="{{ route('checkout.store') }}" method="POST" class="space-y-8"
                x-data="{ submitting: false, mapOpen: false }"
                @pageshow.window="submitting = false"
                @submit="submitting = true">
                @csrf

                {{-- Shipping Details --}}
                <section class="space-y-5">
                    <h2 class="text-lg font-bold text-brand-navy flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-gold-text shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>عنوان التوصيل</span>
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="customer_name" :value="__('الاسم الكامل')" />
                            <x-text-input id="customer_name" type="text" name="customer_name"
                                :value="old('customer_name', Auth::user()?->name)"
                                placeholder="الاسم الثلاثي" autocomplete="name" required />
                            <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="customer_phone" :value="__('رقم الجوال (للتواصل عند التوصيل)')" />
                            <x-text-input id="customer_phone" type="tel" name="customer_phone" dir="ltr"
                                inputmode="tel" autocomplete="tel"
                                class="text-end font-mono"
                                :value="old('customer_phone', Auth::user()?->getAttributes()['phone'] ?? null)"
                                placeholder="05xxxxxxxx" required />
                            <p class="text-xs text-slate-600 mt-1">لضمان التواصل السريع وتنسيق التوصيل.</p>
                            <x-input-error :messages="$errors->get('customer_phone')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="city" :value="__('المدينة')" />
                            <x-text-input id="city" type="text" name="city" :value="old('city')"
                                autocomplete="address-level2" required />
                            <x-input-error :messages="$errors->get('city')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="postal_code" :value="__('الرمز البريدي (اختياري)')" />
                            <x-text-input id="postal_code" type="text" name="postal_code" dir="ltr"
                                inputmode="numeric" autocomplete="postal-code"
                                class="text-end font-mono"
                                :value="old('postal_code')" />
                            <x-input-error :messages="$errors->get('postal_code')" class="mt-2" />
                        </div>

                        <div class="md:col-span-2">
                            <x-input-label for="address" :value="__('العنوان التفصيلي (الحي، الشارع، المعلم)')" />
                            <textarea name="address" id="address" rows="3" autocomplete="street-address" required
                                class="block w-full bg-white text-brand-navy placeholder:text-slate-400 border-slate-300 rounded-xl px-4 py-2.5 text-sm shadow-xs focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/25 transition-colors">{{ old('address') }}</textarea>
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>

                        {{-- Collapsible Map Picker --}}
                        <div class="md:col-span-2 pt-2">
                            <div class="rounded-xl border border-slate-200/90 bg-brand-cream/50 overflow-hidden">
                                <button type="button"
                                    @click="mapOpen = !mapOpen; if (mapOpen) { $nextTick(() => window.initCheckoutMap && window.initCheckoutMap()); }"
                                    :aria-expanded="mapOpen.toString()"
                                    class="w-full px-4 py-3 flex items-center justify-between text-sm font-medium text-brand-navy hover:bg-brand-cream transition-colors cursor-pointer">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-brand-gold-text" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                                        </svg>
                                        <span>تحديد الموقع على الخريطة (اختياري)</span>
                                    </span>
                                    <svg class="w-4 h-4 text-slate-500 transition-transform duration-150" :class="{ 'rotate-180': mapOpen }"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <div x-show="mapOpen" x-cloak class="p-4 pt-2 border-t border-slate-200/80 space-y-3">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-xs text-slate-600">اضغط على الخريطة لتحديد موقع التوصيل بدقة.</p>
                                        <button type="button" id="locate-me-btn"
                                            class="inline-flex items-center gap-1.5 text-xs font-medium bg-white border border-slate-300 text-brand-navy hover:bg-brand-cream px-3 py-1.5 rounded-lg transition-colors cursor-pointer">
                                            <svg class="w-3.5 h-3.5 text-brand-gold-text" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                                    d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm8.94 3A8.994 8.994 0 0013 3.06V1h-2v2.06A8.994 8.994 0 003.06 11H1v2h2.06A8.994 8.994 0 0011 20.94V23h2v-2.06A8.994 8.994 0 0020.94 13H23v-2h-2.06z" />
                                            </svg>
                                            <span>تحديد موقعي الحالي</span>
                                        </button>
                                    </div>

                                    <div id="map" class="w-full rounded-xl border border-slate-200 bg-white" style="height: 300px; z-index: 1;"></div>

                                    <div class="flex justify-end">
                                        <a id="google-maps-link" href="#" target="_blank" rel="noopener noreferrer"
                                            class="hidden text-xs text-brand-gold-text hover:text-brand-navy underline items-center gap-1 font-medium">
                                            <span>فتح الموقع في خرائط جوجل</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
                        </div>
                    </div>
                </section>

                {{-- WhatsApp Order Confirmation Notice --}}
                <section class="bg-brand-cream/60 p-5 rounded-xl border border-slate-200/80 space-y-3">
                    <h2 class="text-base font-bold text-brand-navy flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span>طريقة إتمام الطلب: تأكيد الطلب عبر واتساب</span>
                    </h2>

                    <p class="text-sm text-slate-700 leading-relaxed">
                        سيتم تسجيل طلبك فوراً وتجهيز ملخص كامل برسالة واتساب جاهزة للإرسال لخدمة العملاء لتنسيق الدفع والتوصيل.
                    </p>
                </section>

                <button type="submit" :disabled="submitting"
                    class="w-full bg-brand-navy text-white hover:bg-brand-navy-light font-semibold py-3.5 px-6 rounded-xl transition-colors flex items-center justify-center gap-2 text-base disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer">
                    <svg x-show="submitting" x-cloak class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span>تأكيد الطلب والمتابعة عبر واتساب</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Leaflet CSS & JS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        (function () {
            let map = null;
            let marker = null;

            function updateLocation(lat, lng) {
                if (marker) {
                    marker.setLatLng([lat, lng]);
                } else if (map) {
                    marker = L.marker([lat, lng]).addTo(map);
                }

                const latInput = document.getElementById('latitude');
                const lngInput = document.getElementById('longitude');
                if (latInput) latInput.value = lat;
                if (lngInput) lngInput.value = lng;

                const googleMapsLink = document.getElementById('google-maps-link');
                if (googleMapsLink) {
                    googleMapsLink.href = `https://www.google.com/maps/search/?api=1&query=${lat},${lng}`;
                    googleMapsLink.classList.remove('hidden');
                    googleMapsLink.classList.add('inline-flex');
                }

                fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&accept-language=ar&lat=${lat}&lon=${lng}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.address) {
                            const city = data.address.city || data.address.town || data.address.village || data.address.county || '';
                            if (city) document.getElementById('city').value = city;

                            const postcode = data.address.postcode || '';
                            if (postcode) document.getElementById('postal_code').value = postcode;

                            const road = data.address.road || '';
                            const neighbourhood = data.address.neighbourhood || '';
                            const suburb = data.address.suburb || '';
                            const detailedAddress = [neighbourhood, suburb, road].filter(Boolean).join('، ');
                            if (detailedAddress) {
                                document.getElementById('address').value = detailedAddress;
                            }
                        }
                    })
                    .catch(() => {});
            }

            window.initCheckoutMap = function () {
                if (typeof L === 'undefined') return;

                if (map) {
                    setTimeout(() => map.invalidateSize(), 150);
                    return;
                }

                const existingLat = parseFloat(document.getElementById('latitude')?.value);
                const existingLng = parseFloat(document.getElementById('longitude')?.value);
                const hasCoords = !Number.isNaN(existingLat) && !Number.isNaN(existingLng);
                const initialLat = hasCoords ? existingLat : 24.7136;
                const initialLng = hasCoords ? existingLng : 46.6753;

                map = L.map('map').setView([initialLat, initialLng], hasCoords ? 15 : 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                }).addTo(map);

                if (hasCoords) {
                    marker = L.marker([initialLat, initialLng]).addTo(map);
                }

                map.on('click', function (e) {
                    updateLocation(e.latlng.lat, e.latlng.lng);
                });

                const locateBtn = document.getElementById('locate-me-btn');
                if (locateBtn && navigator.geolocation) {
                    locateBtn.addEventListener('click', function () {
                        navigator.geolocation.getCurrentPosition(function (position) {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;
                            map.setView([lat, lng], 15);
                            updateLocation(lat, lng);
                        });
                    });
                }

                setTimeout(() => map.invalidateSize(), 150);
            };
        })();
    </script>
</x-layout>
