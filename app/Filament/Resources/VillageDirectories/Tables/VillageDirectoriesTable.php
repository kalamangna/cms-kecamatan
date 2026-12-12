<?php

namespace App\Filament\Resources\VillageDirectories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class VillageDirectoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('order')
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Wilayah')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => $state === 'kelurahan' ? 'info' : 'success')
                    ->sortable(),
                TextColumn::make('head_name')
                    ->label('Kepala Desa atau Lurah')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('website_url')
                    ->label('Website')
                    ->placeholder('-')
                    ->url(fn ($record) => $record->website_url, true)
                    ->limit(35),
                TextColumn::make('population_count')
                    ->label('Penduduk')
                    ->numeric()
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('geojson')
                    ->label('Peta')
                    ->badge()
                    ->state(fn ($record): string => filled($record->geojson) ? 'Terpetakan' : 'Belum')
                    ->color(fn (string $state): string => $state === 'Terpetakan' ? 'success' : 'gray'),
                ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Jenis Wilayah')
                    ->options([
                        'desa' => 'Desa',
                        'kelurahan' => 'Kelurahan',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
