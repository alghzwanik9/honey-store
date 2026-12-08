<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Category;
use App\Services\AIService;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
// use Filament\Forms\Set; // Removed to fix IDE error
// use Filament\Forms\Get; // Removed to fix IDE error

use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->label('القسم')
                    ->required(),
                TextInput::make('name')
                    ->label('اسم المنتج')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (string $operation, $state, $set) {
                        if ($operation !== 'create') {
                            return;
                        }

                        // تحويل الاسم العربي إلى إنجليزي (Transliteration) تلقائياً
                        $slug = Str::slug($state);
                        $set('slug', $slug);
                    })
                    ->required(),
                TextInput::make('slug')
                    ->label('الرابط (Slug)')
                    ->required()
                    ->unique(ignoreRecord: true),
                RichEditor::make('description')
                    ->label('الوصف')
                    ->hintAction(
                        Action::make('generate_ai')
                            ->label('✨ توليد بالذكاء الاصطناعي')
                            ->icon('heroicon-m-sparkles')
                            ->action(function ($set, $get) {
                                $name = $get('name');
                                $categoryId = $get('category_id');

                                if (! $name) {
                                    Notification::make()
                                        ->title('الرجاء إدخال اسم المنتج أولاً')
                                        ->warning()
                                        ->send();

                                    return;
                                }

                                $categoryName = Category::find($categoryId)?->name;

                                // Show loading notification
                                Notification::make()
                                    ->title('جاري كتابة الوصف...')
                                    ->info()
                                    ->send();

                                try {
                                    $service = app(AIService::class);
                                    $description = $service->generateProductDescription($name, $categoryName);

                                    if ($description) {
                                        $set('description', $description);
                                        Notification::make()
                                            ->title('تم توليد الوصف بنجاح! 🍯')
                                            ->success()
                                            ->send();
                                    } else {
                                        Notification::make()
                                            ->title('حدث خطأ أثناء التوليد')
                                            ->danger()
                                            ->send();
                                    }
                                } catch (\Exception $e) {
                                    Notification::make()
                                        ->title('حدث خطأ: '.$e->getMessage())
                                        ->danger()
                                        ->send();
                                }
                            })
                    )
                    ->columnSpanFull(),
                TextInput::make('weight')
                    ->label('حجم العبوة / الوزن')
                    ->placeholder('مثال: 1 كيلو، 500 جرام')
                    ->nullable(),
                TextInput::make('price')
                    ->label('السعر')
                    ->required()
                    ->numeric()
                    ->suffix('ر.س'),
                TextInput::make('sale_price')
                    ->label('سعر العرض (اختياري)')
                    ->nullable()
                    ->numeric()
                    ->suffix('ر.س')
                    ->helperText('اتركه فارغاً إذا لم يكن هناك عرض'),
                TextInput::make('stock')
                    ->label('الكمية')
                    ->required()
                    ->numeric()
                    ->default(0),
                FileUpload::make('image_url')
                    ->label('صورة المنتج')
                    ->image()
                    ->imageEditor()
                    ->imageResizeMode('contain')
                    ->imageResizeTargetWidth('800')
                    ->imageResizeTargetHeight('800'),
                Toggle::make('is_active')
                    ->label('مفعل؟')
                    ->required(),
            ]);
    }
}
