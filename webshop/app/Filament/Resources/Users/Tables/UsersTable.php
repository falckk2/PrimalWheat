<?php

namespace App\Filament\Resources\Users\Tables;

use App\Enums\Role;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('role')
                    ->badge()
                    ->searchable(),
                TextColumn::make('farm_name')
                    ->searchable(),
                TextColumn::make('farmer_approved_at')
                    ->label('Farmer approved')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('Not approved'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->options([
                        Role::Consumer->value => 'Consumer',
                        Role::Farmer->value => 'Farmer',
                        Role::Admin->value => 'Admin',
                    ]),
            ])
            ->recordActions([
                Action::make('approveFarmer')
                    ->label('Approve farmer')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (User $record): bool => $record->isFarmer() && $record->farmer_approved_at === null)
                    ->action(fn (User $record) => $record->update(['farmer_approved_at' => now()])),
                Action::make('revokeFarmer')
                    ->label('Revoke approval')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (User $record): bool => $record->isApprovedFarmer())
                    ->action(fn (User $record) => $record->update(['farmer_approved_at' => null])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
