<x-app-layout title="الملف الشخصي">
    <x-slot name="header">
        <h1 class="font-bold text-xl sm:text-2xl text-brand-navy">الملف الشخصي</h1>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6" dir="rtl">
            <div class="surface-card p-6 sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="surface-card p-6 sm:p-8">
                @include('profile.partials.update-password-form')
            </div>

            <div class="bg-white border border-rose-200/80 rounded-2xl shadow-calm p-6 sm:p-8">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
