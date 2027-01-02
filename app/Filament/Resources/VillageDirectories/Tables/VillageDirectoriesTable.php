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
use Illuminate\Database\Eloquent\Builder;

class VillageDirectoriesTable
{
    public static function configure(Table $table): Table
    {
        $isSuperAdmin = fn (): bool => (bool) auth()->user()?->hasRole('super_admin');

        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->select([
                'id',
                'kecamatan_id',
                'name',
                'slug',
                'type',
                'head_name',
                'website_url',
                'area_sq_km',
                'population_count',
                'order',
                'is_active',
            ])->selectRaw("(geojson IS NOT NULL AND geojson != '') AS has_geojson"))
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
                    ->label('Kepala Desa / Lurah')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('area_sq_km')
                    ->label('Luas')
                    ->formatStateUsing(fn ($state): ?string => $state !== null ? number_format((float) $state, 2, ',', '.').' km²' : null)
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('website_url')
                    ->label('Website')
                    ->placeholder('-')
                    ->url(fn ($record): ?string => is_string($record->website_url) && preg_match('#^https?://#i', $record->website_url) === 1 ? $record->website_url : null, true)
                    ->limit(35),
                TextColumn::make('population_count')
                    ->label('Penduduk')
                    ->numeric()
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('has_geojson')
                    ->label('Peta')
                    ->badge()
                    ->state(fn ($record): string => (bool) $record->has_geojson ? 'Terpetakan' : 'Belum')
                    ->color(fn (string $state): string => $state === 'Terpetakan' ? 'success' : 'gray'),
                ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->disabled(fn (): bool => ! auth()->user()?->hasRole('super_admin'))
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
                DeleteAction::make()
                    ->visible($isSuperAdmin),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible($isSuperAdmin),
                ]),
            ]);
    }
}
