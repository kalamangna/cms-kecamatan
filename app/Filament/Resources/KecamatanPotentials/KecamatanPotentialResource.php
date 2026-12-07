<?php

namespace App\Filament\Resources\KecamatanPotentials;

use App\Filament\Resources\KecamatanPotentials\Pages\CreateKecamatanPotential;
use App\Filament\Resources\KecamatanPotentials\Pages\EditKecamatanPotential;
use App\Filament\Resources\KecamatanPotentials\Pages\ListKecamatanPotentials;
use App\Filament\Resources\KecamatanPotentials\Schemas\KecamatanPotentialForm;
use App\Filament\Resources\KecamatanPotentials\Tables\KecamatanPotentialsTable;
use App\Models\KecamatanPotential;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class KecamatanPotentialResource extends Resource
{
    protected static ?string $model = KecamatanPotential::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Profil';

    protected static ?int $navigationSort = 4;

    public static function getModelLabel(): string
    {
        return 'Potensi Kecamatan';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getModelLabel();
    }

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-sparkles';

    public static function form(Schema $schema): Schema
    {
        return KecamatanPotentialForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KecamatanPotentialsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKecamatanPotentials::route('/'),
            'create' => CreateKecamatanPotential::route('/create'),
            'edit' => EditKecamatanPotential::route('/{record}/edit'),
        ];
    }
}
