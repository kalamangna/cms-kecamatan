<?php

namespace App\Filament\Resources\VillageDirectories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VillageDirectoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Desa dan Kelurahan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Wilayah')
                                    ->placeholder('Contoh: Bongki')
                                    ->required()
                                    ->maxLength(255),
                                Select::make('type')
                                    ->label('Jenis Wilayah')
                                    ->options([
                                        'desa' => 'Desa',
                                        'kelurahan' => 'Kelurahan',
                                    ])
                                    ->default('desa')
                                    ->required(),
                                TextInput::make('head_name')
                                    ->label('Kepala Desa atau Lurah')
                                    ->placeholder('Nama lengkap pejabat wilayah')
                                    ->maxLength(255)
                                    ->nullable(),
                                TextInput::make('website_url')
                                    ->label('Tautan Website Resmi')
                                    ->placeholder('https://bongki.sinjaikab.go.id')
                                    ->url()
                                    ->maxLength(255)
                                    ->nullable(),
                                TextInput::make('area_sq_km')
                                    ->label('Luas Wilayah dalam Km²')
                                    ->numeric()
                                    ->step('0.01')
                                    ->minValue(0)
                                    ->nullable(),
                                TextInput::make('population_count')
                                    ->label('Jumlah Penduduk')
                                    ->numeric()
                                    ->minValue(0)
                                    ->nullable(),
                                TextInput::make('order')
                                    ->label('Urutan Tampil')
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0),
                                Toggle::make('is_active')
                                    ->label('Status Aktif')
                                    ->default(true),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
