<?php

namespace App\Filament\Resources\VillageDirectories\Pages;

use App\Filament\Resources\VillageDirectories\VillageDirectoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageDirectories extends ListRecords
{
    protected static string $resource = VillageDirectoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => (bool) auth()->user()?->hasRole('super_admin')),
        ];
    }
}
