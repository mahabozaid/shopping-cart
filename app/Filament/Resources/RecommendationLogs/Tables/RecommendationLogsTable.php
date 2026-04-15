<?php

namespace App\Filament\Resources\RecommendationLogs\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Table;

class RecommendationLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('id')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('product.name')
                    ->label('Context Product')
                    ->searchable()
                    ->placeholder('N/A'),
                \Filament\Tables\Columns\TextColumn::make('search_query')
                    ->searchable()
                    ->placeholder('N/A'),
                \Filament\Tables\Columns\TextColumn::make('suggested_product_ids')
                    ->label('Suggestions Count')
                    ->formatStateUsing(fn ($state): int => is_array($state) ? count($state) : 0),
                \Filament\Tables\Columns\TextColumn::make('algorithm')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'semantic' => 'success',
                        'random' => 'warning',
                        'manual' => 'primary',
                        default => 'gray',
                    }),
                \Filament\Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                // No bulk actions for logs
            ]);
    }
}
