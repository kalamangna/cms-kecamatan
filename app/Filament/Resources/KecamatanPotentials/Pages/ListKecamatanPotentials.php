<?php

namespace App\Filament\Resources\KecamatanPotentials\Pages;

use App\Filament\Resources\KecamatanPotentials\KecamatanPotentialResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKecamatanPotentials extends ListRecords
{
    protected static string $resource = KecamatanPotentialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
