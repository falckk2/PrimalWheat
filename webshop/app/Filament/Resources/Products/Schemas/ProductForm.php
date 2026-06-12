<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->relationship('category', 'name_sv')
                    ->required(),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('name_sv')
                    ->required(),
                TextInput::make('name_en')
                    ->required(),
                Textarea::make('description_sv')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('description_en')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('price_ore')
                    ->label('Price (öre)')
                    ->helperText('6900 = 69,00 kr')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                Select::make('vat_rate')
                    ->label('VAT rate')
                    ->options(['12.00' => '12% (food)', '25.00' => '25% (tools/other)'])
                    ->default('12.00')
                    ->required(),
                TextInput::make('unit')
                    ->required()
                    ->default('kg'),
                TextInput::make('stock_quantity')
                    ->required()
                    ->numeric()
                    ->default(0),
                KeyValue::make('grain_info')
                    ->keyLabel('Fact')
                    ->valueLabel('Value')
                    ->columnSpanFull(),
                FileUpload::make('image_path')
                    ->image()
                    ->disk('public')
                    ->directory('products')
                    ->maxSize(4096),
                Toggle::make('active')
                    ->required(),
            ]);
    }
}
