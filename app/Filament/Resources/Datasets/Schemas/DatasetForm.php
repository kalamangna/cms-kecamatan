<?php

namespace App\Filament\Resources\Datasets\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DatasetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informasi Utama & Sumber Data')
                    ->columnSpanFull()
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        Select::make('source_table')
                            ->label('Sumber Data Utama')
                            ->placeholder('Pilih Sumber Data')
                            ->options([
                                'village_directories' => 'Daftar Desa dan Kelurahan',
                                'manual' => 'Unggah Berkas Manual',
                            ])
                            ->default('village_directories')
                            ->live()
                            ->columnSpanFull()
                            ->required(),

                        TextInput::make('title')->label('Judul Dataset')
                            ->placeholder('Daftar Desa dan Kelurahan Kecamatan')
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('year')->label('Tahun Data')
                            ->placeholder((string) date('Y'))
                            ->default((int) date('Y'))
                            ->readOnly()
                            ->dehydrated()
                            ->length(4)
                            ->required(),

                        TextInput::make('source')->label('Instansi Sumber Data')
                            ->placeholder('Pemerintah Kecamatan')
                            ->default('Pemerintah Kecamatan'),

                        Textarea::make('description')->label('Deskripsi Ringkas Dataset')
                            ->placeholder('Jelaskan cakupan dan peruntukan dataset ini...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Pilih Kolom Data yang Ingin Dipublikasikan')
                    ->description('Pilih kolom data desa dan kelurahan yang dipublikasikan.')
                    ->columnSpanFull()
                    ->columns(12)
                    ->visible(fn ($get) => $get('source_table') === 'village_directories')
                    ->schema([
                        CheckboxList::make('selected_columns')
                            ->label('Pilihan Kolom Publik')
                            ->columnSpanFull()
                            ->columns(['default' => 1, 'sm' => 2, 'md' => 3])
                            ->options([
                                'name' => 'Nama Desa atau Kelurahan',
                                'type' => 'Jenis Wilayah',
                                'head_name' => 'Kepala Desa atau Lurah',
                                'website_url' => 'Tautan Website Resmi',
                                'area_sq_km' => 'Luas Wilayah Km²',
                                'population_count' => 'Jumlah Penduduk',
                            ])
                            ->default(['name', 'type', 'head_name', 'website_url', 'area_sq_km', 'population_count']),
                    ]),

                Section::make('Berkas Unduhan Manual')
                    ->description('Khusus sumber Unggah Berkas Manual.')
                    ->columnSpanFull()
                    ->columns(['default' => 1, 'md' => 3])
                    ->visible(fn ($get) => $get('source_table') === 'manual')
                    ->schema([
                        FileUpload::make('file_csv')->label('Berkas CSV')
                            ->disk('public')
                            ->directory('datasets/csv')
                            ->acceptedFileTypes(['text/csv', 'text/plain']),
                        FileUpload::make('file_xlsx')->label('Berkas XLSX')
                            ->disk('public')
                            ->directory('datasets/xlsx')
                            ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']),
                        FileUpload::make('file_pdf')->label('Berkas PDF')
                            ->disk('public')
                            ->directory('datasets/pdf')
                            ->acceptedFileTypes(['application/pdf']),
                    ]),
            ]);
    }
}
