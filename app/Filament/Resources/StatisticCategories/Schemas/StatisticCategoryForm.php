<?php

namespace App\Filament\Resources\StatisticCategories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StatisticCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kategori')
                    ->description('Pengaturan nama, status tampil, dan deskripsi kategori statistik.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kategori')
                            ->required()
                            ->placeholder('Pendidikan atau Kesehatan')
                            ->helperText('Nama unik kategori statistik kecamatan.'),
                        Toggle::make('is_active')
                            ->label('Status Publik')
                            ->default(true),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->placeholder('Data fasilitas pendidikan dan kesehatan di wilayah kecamatan')
                            ->helperText('Keterangan tambahan mengenai kategori ini.')
                            ->rows(3),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),
            ])
            ->columns(1);
    }
}
