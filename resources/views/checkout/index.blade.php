<x-layout title="إتمام الطلب">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" dir="rtl">

        {{-- 3-Step Flow Indicator --}}
        <nav aria-label="خطوات إتمام الطلب" class="mb-8">
            <ol class="flex items-center justify-center gap-3 sm:gap-6 text-xs sm:text-sm">
                <li class="flex items-center gap-2 text-emerald-700 font-medium">
                    <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center text-xs font-mono">1</span>
                    <span>السلة</span>
                </li>
                <li class="w-8 h-px bg-slate-300" aria-hidden="true"></li>
                <li class="flex items-center gap-2 text-brand-navy font-semibold" aria-current="step">
                    <span class="w-6 h-6 rounded-full bg-brand-navy text-white flex items-center justify-center text-xs font-mono">2</span>
                    <span>بيانات التوصيل</span>
                </li>
                <li class="w-8 h-px bg-slate-300" aria-hidden="true"></li>
                <li class="flex items-center gap-2 text-slate-600 font-medium">
                    <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center text-xs font-mono">3</span>
                    <span>التأكيد عبر واتساب</span>
                </li>
            </ol>
        </nav>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy">إتمام الطلب</h1>
                <p class="text-sm text-slate-600 mt-1">مرحباً {{ Auth::user()->name }}، أكمل عنوان التوصيل ليتم تجهيز طلبك وتأكيد الدفع عبر الواتساب.</p>
            </div>
            <div class="bg-white border border-slate-200/80 rounded-xl px-4 py-3 flex items-center justify-between sm:justify-start gap-4 shrink-0">
                <span class="text-sm text-slate-600 font-medium">الإجمالي النهائي</span>
                <span class="flex items-center gap-1 text-brand-navy">
                    <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-xl font-bold">{{ number_format($total) }}</span>
                    <x-currency-symbol class="text-slate-600 text-xs" />
                </span>
            </div>
        </div>

        @if ($errors->any())
            <div role="alert" class="alert-pastel-error mb-6">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-semibold mb-1">يرجى مراجعة الحقول التالية:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST"
            x-data="{ mapOpen: false, submitting: false }"
            @submit="submitting = true"
            @pageshow.window="submitting = false"
            class="space-y-6">
            @csrf

            <!-- Shipping Address -->
            <section class="surface-card p-6 sm:p-8">
                <h2 class="text-lg font-semibold text-brand-navy mb-6 flex items-center gap-2.5 pb-4 border-b border-slate-100">
                    <svg class="w-5 h-5 text-brand-gold-dark shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>عنوان التوصيل</span>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                    <div class="md:col-span-2">
                        <x-input-label for="customer_phone" value="رقم الجوال (للتواصل عند التوصيل) *" />
                        <x-text-input id="customer_phone" class="w-full font-mono text-right" dir="ltr"
                            type="tel" name="customer_phone" inputmode="tel" autocomplete="tel"
                            :value="old('customer_phone', Auth::user()->phone)"
                            placeholder="05xxxxxxxx" required />
                        <p class="text-xs text-slate-600 mt-1.5">أدخل رقم الجوال لضمان التواصل السريع معك.</p>
                        <x-input-error :messages="$errors->get('customer_phone')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="city" value="المدينة *" />
                        <x-text-input id="city" class="w-full" type="text" name="city"
                            autocomplete="address-level2" :value="old('city')" required />
                        <x-input-error :messages="$errors->get('city')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="postal_code" value="الرمز البريدي (اختياري)" />
                        <x-text-input id="postal_code" class="w-full font-mono text-right" dir="ltr"
                            type="text" inputmode="numeric" autocomplete="postal-code"
                            name="postal_code" :value="old('postal_code')" />
                        <x-input-error :messages="$errors->get('postal_code')" class="mt-2" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="address" value="العنوان التفصيلي (الحي، الشارع، أقرب معلم) *" />
                        <textarea name="address" id="address" rows="3" autocomplete="street-address" required
                            class="w-full bg-white text-slate-900 placeholder:text-slate-400 border border-slate-300 rounded-xl px-4 py-3 text-base sm:text-sm leading-relaxed focus:border-brand-gold-dark focus:ring-2 focus:ring-brand-gold/25 transition-colors">{{ old('address') }}</textarea>
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>

                    {{-- Collapsible Map Picker --}}
                    <div class="md:col-span-2 pt-2">
                        <button type="button"
                            @click="mapOpen = !mapOpen; if (mapOpen) { $nextTick(() => { if (window.riwaaInitMap) window.riwaaInitMap(); }); }"
                            :aria-expanded="mapOpen.toString()"
                            aria-controls="checkout-map-panel"
                            class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-sm font-medium text-slate-800 transition-colors">
                            <svg class="w-4 h-4 text-brand-gold-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            <span x-text="mapOpen ? 'إخفاء الخريطة' : 'تحديد الموقع على الخريطة (اختياري)'"></span>
                        </button>

                        <div id="checkout-map-panel" x-show="mapOpen" x-transition x-cloak class="mt-4">
                            <div id="map" class="w-full rounded-xl border border-slate-300 overflow-hidden bg-slate-50" style="height: 300px; z-index: 1;"></div>
                            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
                            <div class="flex flex-wrap justify-between items-center gap-2 mt-2">
                                <p class="text-xs text-slate-600">اضغط على الخريطة لتعبئة المدينة والعنوان تلقائياً.</p>
                                <a id="google-maps-link" href="#" target="_blank" rel="noopener noreferrer"
                                    class="hidden text-xs text-brand-gold-text hover:underline items-center gap-1 font-medium">
                                    <span>فتح في <span dir="ltr" class="inline-block whitespace-nowrap">Google Maps</span></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- WhatsApp Payment Notice -->
            <section class="surface-card p-6 sm:p-8">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-200/80 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <h2 class="text-base font-semibold text-brand-navy">طريقة الدفع: عبر الواتساب مباشرة</h2>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            بعد تسجيل الطلب، سيظهر لك زر مباشر لإرسال تفاصيل طلبك إلى رقم الواتساب
                            <span dir="ltr" class="inline-block whitespace-nowrap font-mono font-medium text-brand-navy">{{ $storeWhatsappDisplay ?? '0500000000' }}</span>
                            لتأكيد الطلب وإتمام الدفع وتنسيق التوصيل.
                        </p>
                    </div>
                </div>
            </section>

            <button type="submit" :disabled="submitting"
                class="w-full min-h-[52px] bg-brand-navy text-white hover:bg-brand-navy-light disabled:opacity-70 font-semibold rounded-xl transition-colors flex items-center justify-center gap-2 text-base">
                <svg x-show="submitting" x-cloak class="animate-spin h-5 w-5 text-brand-gold-light" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span x-text="submitting ? 'جاري حفظ الطلب...' : 'تأكيد الطلب والمتابعة عبر الواتساب'">تأكيد الطلب والمتابعة عبر الواتساب</span>
            </button>
        </form>
    </div>

    <!-- Leaflet CSS & JS (loaded lazily on expand) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        (function() {
            var mapInstance = null;
            var marker = null;

            function updateLocation(lat, lng) {
                if (marker) {
                    marker.setLatLng([lat, lng]);
                } else {
                    marker = L.marker([lat, lng]).addTo(mapInstance);
                }

                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;

                var googleMapsLink = document.getElementById('google-maps-link');
                if (googleMapsLink) {
                    googleMapsLink.href = 'https://www.google.com/maps/search/?api=1&query=' + lat + ',' + lng;
                    googleMapsLink.classList.remove('hidden');
                    googleMapsLink.classList.add('inline-flex');
                }

                fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&accept-language=ar&lat=' + lat + '&lon=' + lng)
                    .then(function(response) { return response.json(); })
                    .then(function(data) {
                        if (data.address) {
                            var city = data.address.city || data.address.town || data.address.village || data.address.county || '';
                            if (city) document.getElementById('city').value = city;

                            var postcode = data.address.postcode || '';
                            if (postcode) document.getElementById('postal_code').value = postcode;

                            var road = data.address.road || '';
                            var neighbourhood = data.address.neighbourhood || '';
                            var suburb = data.address.suburb || '';
                            var detailedAddress = [neighbourhood, suburb, road].filter(Boolean).join('، ');
                            if (detailedAddress) {
                                document.getElementById('address').value = detailedAddress;
                            }
                        }
                    })
                    .catch(function(error) { console.error('Error fetching address:', error); });
            }

            window.riwaaInitMap = function() {
                if (mapInstance) {
                    setTimeout(function() { mapInstance.invalidateSize(); }, 150);
                    return;
                }

                mapInstance = L.map('map').setView([24.7136, 46.6753], 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(mapInstance);

                mapInstance.on('click', function(e) {
                    updateLocation(e.latlng.lat, e.latlng.lng);
                });

                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        var lat = position.coords.latitude;
                        var lng = position.coords.longitude;
                        mapInstance.setView([lat, lng], 15);
                        updateLocation(lat, lng);
                    });
                }

                setTimeout(function() { mapInstance.invalidateSize(); }, 200);
            };
        })();
    </script>
</x-layout>
