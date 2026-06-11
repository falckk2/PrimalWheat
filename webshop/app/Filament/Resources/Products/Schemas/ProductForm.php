<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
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
                    ->relationship('category', 'id')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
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
                    ->required()
                    ->numeric(),
                TextInput::make('unit')
                    ->required()
                    ->default('kg'),
                TextInput::make('stock_quantity')
                    ->required()
                    ->numeric()
                    ->default(0),
                Textarea::make('grain_info')
                    ->columnSpanFull(),
                FileUpload::make('image_path')
                    ->image(),
                Toggle::make('active')
                    ->required(),
            ]);
    }
}
