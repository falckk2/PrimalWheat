<?php

namespace App\Filament\Resources\Listings\Schemas;

use App\Enums\ListingFormat;
use App\Enums\ListingStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ListingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('seller_id')
                    ->relationship('seller', 'name')
                    ->required(),
                Select::make('format')
                    ->options(ListingFormat::class)
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('grain_type'),
                TextInput::make('harvest_year')
                    ->numeric(),
                TextInput::make('quantity_total')
                    ->required()
                    ->numeric(),
                TextInput::make('quantity_available')
                    ->required()
                    ->numeric(),
                TextInput::make('unit')
                    ->required()
                    ->default('kg'),
                TextInput::make('price_ore')
                    ->required()
                    ->numeric(),
                TextInput::make('buy_now_price_ore')
                    ->numeric(),
                TextInput::make('min_increment_ore')
                    ->required()
                    ->numeric()
                    ->default(500),
                DateTimePicker::make('ends_at'),
                Select::make('status')
                    ->options(ListingStatus::class)
                    ->default('active')
                    ->required(),
            ]);
    }
}
