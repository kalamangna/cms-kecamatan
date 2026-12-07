<?php

namespace App\Filament\Resources\KecamatanPotentials\Pages;

use App\Filament\Resources\KecamatanPotentials\KecamatanPotentialResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKecamatanPotential extends EditRecord
{
    protected static string $resource = KecamatanPotentialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
