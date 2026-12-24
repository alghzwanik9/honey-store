<x-app-layout title="الملف الشخصي">
    <x-slot name="header">
        <h1 class="font-bold text-xl text-brand-navy leading-tight">
            {{ __('الملف الشخصي') }}
        </h1>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6" dir="rtl">
            <div class="surface-card p-6 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="surface-card p-6 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="surface-card p-6 sm:p-8 border-rose-200/80">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
