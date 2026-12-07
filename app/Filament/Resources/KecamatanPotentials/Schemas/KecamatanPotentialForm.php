<?php

namespace App\Filament\Resources\KecamatanPotentials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KecamatanPotentialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Potensi Kecamatan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')->label('Judul Potensi')
                                    ->placeholder('Sentra Kuliner Pesisir Lappa')
                                    ->helperText('Nama potensi keunggulan kecamatan.')
                                    ->required()
                                    ->maxLength(255),
                                Select::make('category')->label('Kategori')
                                    ->placeholder('Pilih Kategori')
                                    ->helperText('Kelompok sektor potensi kecamatan.')
                                    ->options([
                                        'Pariwisata' => 'Pariwisata',
                                        'Pertanian & Perkebunan' => 'Pertanian & Perkebunan',
                                        'Peternakan' => 'Peternakan',
                                        'Industri Kreatif' => 'Industri Kreatif',
                                        'UMKM' => 'UMKM',
                                        'Seni & Budaya' => 'Seni & Budaya',
                                    ])
                                    ->required(),
                            ])
                            ->columnSpanFull(),
                        RichEditor::make('description')->label('Deskripsi')
                            ->placeholder('Uraikan keunggulan dan daya tarik potensi kecamatan ini...')
                            ->helperText('Penjelasan rinci mengenai potensi kecamatan.')
                            ->required()
                            ->columnSpanFull(),
                        FileUpload::make('image')->label('Foto Pendukung')
                            ->helperText('Unggah foto potensi kecamatan. Maksimal 2 MB.')
                            ->disk('public')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->imageResizeTargetWidth(1000)
                            ->maxSize(2048)
                            ->nullable()
                            ->directory('potentials')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
