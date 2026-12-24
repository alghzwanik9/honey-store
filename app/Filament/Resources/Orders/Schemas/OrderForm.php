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
                Select::make('payment_status')
                    ->label('حالة الدفع (واتساب)')
                    ->options([
                        'pending' => 'بانتظار الدفع',
                        'paid' => 'مدفوع',
                    ])
                    ->required()
                    ->default('pending'),
                Select::make('status')
                    ->label('حالة الطلب')
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'shipped' => 'تم الشحن',
                        'completed' => 'مكتمل',
                        'cancelled' => 'ملغي',
                    ])
                    ->required()
                    ->default('pending'),
            ]);
    }
}
