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
            ->columns(12)
            ->components([
                Section::make('Informasi Utama & Sumber Data')
                    ->description('Judul dan sumber data dataset.')
                    ->columnSpanFull()
                    ->columns(12)
                    ->schema([
                        Select::make('source_table')
                            ->label('Sumber Data Utama')
                            ->placeholder('Pilih Sumber Data')
                            ->helperText('Pilih asal basis data.')
                            ->options([
                                'village_directories' => 'Daftar Desa dan Kelurahan Binaan',
                                'manual' => 'Upload Berkas Manual',
                            ])
                            ->default('village_directories')
                            ->live()
                            ->columnSpanFull()
                            ->required(),

                        TextInput::make('title')->label('Judul Dataset')
                            ->placeholder('Daftar Desa dan Kelurahan Binaan Kecamatan')
                            ->helperText('Nama resmi kelompok data terbuka.')
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('year')->label('Tahun Data')
                            ->placeholder('2026')
                            ->helperText('Tahun data ini diterbitkan.')
                            ->default(2026)
                            ->readOnly()
                            ->dehydrated()
                            ->length(4)
                            ->required()
                            ->columnSpan(6),

                        TextInput::make('source')->label('Instansi Sumber Data')
                            ->placeholder('Pemerintah Kecamatan')
                            ->helperText('Nama instansi penyedia atau pemilik data.')
                            ->default('Pemerintah Kecamatan')
                            ->columnSpan(6),

                        Textarea::make('description')->label('Deskripsi Ringkas Dataset')
                            ->placeholder('Jelaskan cakupan dan peruntukan dataset ini...')
                            ->helperText('Tujuan dan cakupan publikasi data.')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Pilih Kolom Data yang Ingin Dipublikasikan')
                    ->description('Pilih kolom data wilayah binaan yang dipublikasikan.')
                    ->columnSpanFull()
                    ->columns(12)
                    ->visible(fn ($get) => $get('source_table') === 'village_directories')
                    ->schema([
                        CheckboxList::make('selected_columns')
                            ->label('Pilihan Kolom Publik')
                            ->helperText('Centang atribut yang ingin disertakan pada unduhan.')
                            ->columnSpanFull()
                            ->columns(3)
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
                    ->description('Isi hanya untuk tipe Upload Manual.')
                    ->columnSpanFull()
                    ->columns(12)
                    ->visible(fn ($get) => $get('source_table') === 'manual')
                    ->schema([
                        FileUpload::make('file_csv')->label('Berkas CSV')
                            ->helperText('Unggah berkas data CSV.')
                            ->disk('public')
                            ->directory('datasets/csv')
                            ->acceptedFileTypes(['text/csv', 'text/plain'])
                            ->columnSpan(4),
                        FileUpload::make('file_xlsx')->label('Berkas XLSX')
                            ->helperText('Unggah berkas spreadsheet Excel.')
                            ->disk('public')
                            ->directory('datasets/xlsx')
                            ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                            ->columnSpan(4),
                        FileUpload::make('file_pdf')->label('Berkas PDF')
                            ->helperText('Unggah dokumen cetak PDF.')
                            ->disk('public')
                            ->directory('datasets/pdf')
                            ->acceptedFileTypes(['application/pdf'])
                            ->columnSpan(4),
                    ]),
            ]);
    }
}
