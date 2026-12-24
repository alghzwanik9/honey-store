<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Cache;

class ManageStoreSettings extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'إعدادات المتجر';
    protected static ?string $title = 'إعدادات المتجر';
    protected static ?int $navigationSort = 10;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'whatsapp_number' => Setting::where('key', 'whatsapp_number')->value('value') ?? config('services.whatsapp.number', '966500000000'),
            'announcement_active' => Setting::where('key', 'announcement_active')->value('value') == '1',
            'announcement_text' => Setting::where('key', 'announcement_text')->value('value') ?? '',
            'new_products_active' => Setting::where('key', 'new_products_active')->value('value') == '1',
            'new_products_count' => Setting::where('key', 'new_products_count')->value('value') ?? '4',
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            \Filament\Schemas\Components\Form::make([
                \Filament\Schemas\Components\EmbeddedSchema::make('form'),
            ])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    \Filament\Schemas\Components\Actions::make($this->getFormActions()),
                ]),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('الدفع والتواصل عبر الواتساب')
                    ->description('رقم الواتساب المعتمد لاستقبال تأكيدات الطلبات والدفع')
                    ->schema([
                        TextInput::make('whatsapp_number')
                            ->label('رقم الواتساب')
                            ->placeholder('9665xxxxxxxx أو 05xxxxxxxx')
                            ->helperText('أدخل الرقم بصيغة دولية مثل 966500000000 أو محلية مثل 0500000000')
                            ->required()
                            ->maxLength(20),
                    ])->columns(1),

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

        Setting::updateOrCreate(['key' => 'whatsapp_number'], ['value' => $data['whatsapp_number'], 'type' => 'string']);
        Setting::updateOrCreate(['key' => 'announcement_active'], ['value' => $data['announcement_active'] ? '1' : '0', 'type' => 'boolean']);
        Setting::updateOrCreate(['key' => 'announcement_text'], ['value' => $data['announcement_text'], 'type' => 'string']);
        Setting::updateOrCreate(['key' => 'new_products_active'], ['value' => $data['new_products_active'] ? '1' : '0', 'type' => 'boolean']);
        Setting::updateOrCreate(['key' => 'new_products_count'], ['value' => $data['new_products_count'], 'type' => 'integer']);

        Cache::forget('store_public_settings');
        Cache::forget('store_whatsapp_number');

        Notification::make()
            ->success()
            ->title('تم الحفظ')
            ->body('تم حفظ إعدادات المتجر بنجاح.')
            ->send();
    }
}
