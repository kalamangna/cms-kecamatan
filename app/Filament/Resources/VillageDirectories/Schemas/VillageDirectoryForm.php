<?php

namespace App\Filament\Resources\VillageDirectories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class VillageDirectoryForm
{
    public static function configure(Schema $schema): Schema
    {
        $isSuperAdmin = fn (): bool => (bool) auth()->user()?->hasRole('super_admin');
        $isNotSuperAdmin = fn (): bool => ! auth()->user()?->hasRole('super_admin');

        return $schema
            ->components([
                Section::make('Informasi Desa / Kelurahan')
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 2])
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Wilayah')
                                    ->required()
                                    ->maxLength(255)
                                    ->disabled($isNotSuperAdmin)
                                    ->dehydrated($isSuperAdmin),
                                Select::make('type')
                                    ->label('Jenis Wilayah')
                                    ->options([
                                        'desa' => 'Desa',
                                        'kelurahan' => 'Kelurahan',
                                    ])
                                    ->default('desa')
                                    ->required()
                                    ->live()
                                    ->disabled($isNotSuperAdmin)
                                    ->dehydrated($isSuperAdmin),
                                TextInput::make('head_name')
                                    ->label(fn (Get $get): string => $get('type') === 'kelurahan' ? 'Lurah' : 'Kepala Desa')
                                    ->maxLength(255)
                                    ->nullable(),
                                TextInput::make('website_url')
                                    ->label('Tautan Website Resmi')
                                    ->placeholder('https://bongki.sinjaikab.go.id')
                                    ->url()
                                    ->rule('url:http,https')
                                    ->maxLength(255)
                                    ->extraInputAttributes(['inputmode' => 'url'])
                                    ->disabled($isNotSuperAdmin)
                                    ->dehydrated($isSuperAdmin)
                                    ->nullable(),
                                TextInput::make('area_sq_km')
                                    ->label('Luas Wilayah')
                                    ->placeholder('12.50')
                                    ->suffix('km²')
                                    ->numeric()
                                    ->step('0.01')
                                    ->minValue(0)
                                    ->extraInputAttributes(['inputmode' => 'decimal'])
                                    ->disabled($isNotSuperAdmin)
                                    ->dehydrated($isSuperAdmin)
                                    ->nullable(),
                                TextInput::make('population_count')
                                    ->label('Jumlah Penduduk')
                                    ->integer()
                                    ->minValue(0)
                                    ->extraInputAttributes(['inputmode' => 'numeric'])
                                    ->nullable(),
                                Toggle::make('is_active')
                                    ->label('Status Aktif')
                                    ->default(true)
                                    ->disabled($isNotSuperAdmin)
                                    ->dehydrated($isSuperAdmin),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
