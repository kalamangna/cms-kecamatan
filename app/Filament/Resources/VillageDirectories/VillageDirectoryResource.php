<?php

namespace App\Filament\Resources\VillageDirectories;

use App\Filament\Resources\VillageDirectories\Pages\CreateVillageDirectory;
use App\Filament\Resources\VillageDirectories\Pages\EditVillageDirectory;
use App\Filament\Resources\VillageDirectories\Pages\ListVillageDirectories;
use App\Filament\Resources\VillageDirectories\Schemas\VillageDirectoryForm;
use App\Filament\Resources\VillageDirectories\Tables\VillageDirectoriesTable;
use App\Models\VillageDirectory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class VillageDirectoryResource extends Resource
{
    protected static ?string $model = VillageDirectory::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Wilayah';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    public static function getModelLabel(): string
    {
        return 'Desa dan Kelurahan Binaan';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getModelLabel();
    }

    public static function form(Schema $schema): Schema
    {
        return VillageDirectoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VillageDirectoriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVillageDirectories::route('/'),
            'create' => CreateVillageDirectory::route('/create'),
            'edit' => EditVillageDirectory::route('/{record}/edit'),
        ];
    }
}
