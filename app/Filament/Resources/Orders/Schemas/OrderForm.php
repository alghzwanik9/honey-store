<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('customer_name')
                    ->label('اسم العميل')
                    ->required()
                    ->readonly(),
                TextInput::make('customer_phone')
                    ->label('رقم الجوال')
                    ->tel()
                    ->required()
                    ->readonly(),
                TextInput::make('user_id')
                    ->label('رقم المستخدم')
                    ->numeric()
                    ->readonly(),
                TextInput::make('total_amount')
                    ->label('الإجمالي')
                    ->required()
                    ->numeric()
                    ->suffix('ر.س')
                    ->readonly(),
                Select::make('payment_method')
                    ->label('طريقة الدفع')
                    ->options([
                        'whatsapp' => 'طلب عبر واتساب',
                        'cod' => 'الدفع عند الاستلام',
                        'card' => 'بطاقة مدى / ائتمان',
                        'tamara' => 'تمارا',
                        'tabby' => 'تابي',
                    ])
                    ->disabled()
                    ->dehydrated(false),
                Select::make('status')
                    ->label('حالة الطلب')
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'confirmed' => 'تم التأكيد',
                        'processing' => 'جاري التجهيز',
                        'shipped' => 'تم الشحن',
                        'completed' => 'مكتمل',
                        'cancelled' => 'ملغي',
                    ])
                    ->required()
                    ->default('pending'),
            ]);
    }
}
