<?php

namespace App\Filament\Resources\VillageDirectories\Pages;

use App\Filament\Resources\VillageDirectories\VillageDirectoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVillageDirectory extends EditRecord
{
    protected static string $resource = VillageDirectoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn (): bool => (bool) auth()->user()?->hasRole('super_admin')),
        ];
    }
}
