<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\DeliveryMethod;
use App\Enums\OrderStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                Select::make('delivery_method')
                    ->options(DeliveryMethod::class)
                    ->required(),
                TextInput::make('carrier'),
                TextInput::make('pickup_point'),
                TextInput::make('street'),
                TextInput::make('postal_code'),
                TextInput::make('city'),
                Select::make('status')
                    ->options(OrderStatus::class)
                    ->default('pending')
                    ->required(),
                TextInput::make('total_ore')
                    ->required()
                    ->numeric(),
                TextInput::make('currency')
                    ->required()
                    ->default('SEK'),
            ]);
    }
}
