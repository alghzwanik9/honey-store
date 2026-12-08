<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Services\StoreSettingsService;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;

class ManageStoreSettings extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'إعدادات المتجر';

    protected static ?string $title = 'إعدادات المنصة المتقدمة';

    protected static ?int $navigationSort = 10;

    // We intentionally removed the custom $view so it falls back to native Filament page view

    public ?array $data = [];

    public function mount(): void
    {
        $service = app(StoreSettingsService::class);
        $settings = $service->all();

        $whatsapp = trim((string) ($settings['store_whatsapp'] ?? ''));
        $phone = trim((string) ($settings['store_phone'] ?? ''));
        $email = trim((string) ($settings['store_email'] ?? ''));
        $tiktok = trim((string) ($settings['store_tiktok_url'] ?? ''));

        $this->form->fill([
            'announcement_active' => ($settings['announcement_active'] ?? '0') === '1',
            'announcement_text' => $settings['announcement_text'] ?? '',
            'new_products_active' => ($settings['new_products_active'] ?? '0') === '1',
            'new_products_count' => $settings['new_products_count'] ?? '4',
            'store_whatsapp' => $whatsapp !== '' ? $whatsapp : $service->whatsappNumber(),
            'store_phone' => $phone !== '' ? $phone : $service->phone(),
            'store_email' => $email !== '' ? $email : $service->email(),
            'store_tiktok_url' => $tiktok !== '' ? $tiktok : ($service->tiktokUrl() ?? ''),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([
                EmbeddedSchema::make('form'),
            ])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make($this->getFormActions()),
                ]),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('الشريط الإعلاني أعلى الموقع')
                    ->description('تحكم في الشريط الذي يظهر أعلى جميع الصفحات')
                    ->schema([
                        Toggle::make('announcement_active')
                            ->label('تفعيل الشريط الإعلاني')
                            ->onColor('success')
                            ->offColor('danger'),
                        TextInput::make('announcement_text')
                            ->label('نص الإعلان')
                            ->placeholder('مثال: شحن مجاني للطلبات فوق 500 ريال')
                            ->columnSpanFull(),
                    ])->columns(1),

                Section::make('قسم أحدث المنتجات (الصفحة الرئيسية)')
                    ->description('تحكم في قسم المنتجات الجديدة في الصفحة الرئيسية')
                    ->schema([
                        Toggle::make('new_products_active')
                            ->label('تفعيل قسم أحدث المنتجات')
                            ->onColor('success')
                            ->offColor('danger'),
                        TextInput::make('new_products_count')
                            ->label('عدد المنتجات المعروضة')
                            ->numeric()
                            ->default(4)
                            ->minValue(4)
                            ->maxValue(12),
                    ])->columns(1),

                Section::make('بيانات التواصل والطلب عبر واتساب')
                    ->description('رقم الواتساب وبيانات التواصل الظاهرة للعملاء')
                    ->schema([
                        TextInput::make('store_whatsapp')
                            ->label('رقم الواتساب (بدون +)')
                            ->placeholder('966500000000')
                            ->tel(),
                        TextInput::make('store_phone')
                            ->label('رقم الجوال للعرض')
                            ->placeholder('0500000000')
                            ->tel(),
                        TextInput::make('store_email')
                            ->label('البريد الإلكتروني')
                            ->email()
                            ->placeholder('info@riwaa.store'),
                        TextInput::make('store_tiktok_url')
                            ->label('رابط تيك توك')
                            ->url()
                            ->placeholder('https://tiktok.com/@...'),
                    ])->columns(2),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('حفظ التعديلات')
                ->color('primary')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::updateOrCreate(['key' => 'announcement_active'], ['value' => $data['announcement_active'] ? '1' : '0', 'type' => 'boolean']);
        Setting::updateOrCreate(['key' => 'announcement_text'], ['value' => $data['announcement_text'] ?? '', 'type' => 'string']);
        Setting::updateOrCreate(['key' => 'new_products_active'], ['value' => $data['new_products_active'] ? '1' : '0', 'type' => 'boolean']);
        Setting::updateOrCreate(['key' => 'new_products_count'], ['value' => $data['new_products_count'] ?? '4', 'type' => 'integer']);
        Setting::updateOrCreate(['key' => 'store_whatsapp'], ['value' => $data['store_whatsapp'] ?? '', 'type' => 'string']);
        Setting::updateOrCreate(['key' => 'store_phone'], ['value' => $data['store_phone'] ?? '', 'type' => 'string']);
        Setting::updateOrCreate(['key' => 'store_email'], ['value' => $data['store_email'] ?? '', 'type' => 'string']);
        Setting::updateOrCreate(['key' => 'store_tiktok_url'], ['value' => $data['store_tiktok_url'] ?? '', 'type' => 'string']);

        app(StoreSettingsService::class)->clearCache();

        Notification::make()
            ->success()
            ->title('تم الحفظ')
            ->body('تم حفظ إعدادات المتجر بنجاح.')
            ->send();
    }
}
