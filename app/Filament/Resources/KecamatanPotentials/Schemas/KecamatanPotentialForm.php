<?php

namespace App\Filament\Resources\KecamatanPotentials\Schemas;

use App\Models\KecamatanPotential;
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
                        Grid::make(['default' => 1, 'md' => 2])
                            ->schema([
                                TextInput::make('title')->label('Judul Potensi')
                                    ->placeholder('Sentra Kuliner Pesisir Lappa')
                                    ->required()
                                    ->maxLength(255),
                                Select::make('category')->label('Kategori')
                                    ->placeholder('Pilih Kategori')
                                    ->options(KecamatanPotential::CATEGORIES)
                                    ->required(),
                            ])
                            ->columnSpanFull(),
                        RichEditor::make('description')->label('Deskripsi')
                            ->placeholder('Uraikan keunggulan dan daya tarik potensi kecamatan ini...')
                            ->required()
                            ->columnSpanFull(),
                        FileUpload::make('image')->label('Foto Pendukung')
                            ->helperText('Unggah foto format JPG, PNG, atau WebP. Maksimal 2 MB.')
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
