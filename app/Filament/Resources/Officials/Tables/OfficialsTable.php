<?php

namespace App\Filament\Resources\Officials\Tables;

use App\Models\Official;
use App\Models\VillageDirectory;
use App\Services\OfficialTransferService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use RuntimeException;

class OfficialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')->label('Foto')
                    ->circular()
                    ->defaultImageUrl(asset('img/meta.webp')),
                TextColumn::make('name')->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nip')->label('NIP')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('position')->label('Jabatan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('rank')->label('Pangkat')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('parent.name')->label('Atasan')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('level')->label('Tingkat')
                    ->formatStateUsing(fn ($state) => match ((int) $state) {
                        1 => 'Camat',
                        2 => 'Sekretaris Kecamatan',
                        3 => 'Kepala Seksi atau Kasubag',
                        4 => 'Staf Kecamatan',
                        default => 'Lainnya',
                    })
                    ->sortable(),
                TextColumn::make('source')->label('Sumber')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => $state === 'simpeg' ? 'SIMPEG' : 'Manual')
                    ->color(fn (?string $state): string => $state === 'simpeg' ? 'info' : 'gray')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('order')->label('Urutan')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('transferToKelurahan')
                    ->label('Pindahkan ke Kelurahan')
                    ->icon('heroicon-o-arrow-right-circle')
                    ->color('warning')
                    ->visible(function (Official $record): bool {
                        if ((int) $record->level <= 1 || blank($record->nip)) {
                            return false;
                        }

                        return once(fn (): bool => VillageDirectory::where('type', 'kelurahan')
                            ->where('is_active', true)
                            ->whereNotNull('website_url')
                            ->exists());
                    })
                    ->form([
                        Select::make('village_directory_id')
                            ->label('Kelurahan Tujuan')
                            ->placeholder('Pilih Kelurahan')
                            ->options(fn (): array => VillageDirectory::query()
                                ->where('type', 'kelurahan')
                                ->where('is_active', true)
                                ->whereNotNull('website_url')
                                ->orderBy('name')
                                ->pluck('name', 'id')
                                ->all())
                            ->required()
                            ->searchable(),
                    ])
                    ->requiresConfirmation()
                    ->modalHeading('Pindahkan Pegawai ke Kelurahan')
                    ->modalDescription('Data pegawai akan dikirim ke portal kelurahan tujuan dan dikeluarkan dari daftar aparatur kecamatan.')
                    ->modalSubmitActionLabel('Pindahkan Pegawai')
                    ->action(function (Official $record, array $data, OfficialTransferService $transferService): void {
                        $kelurahan = VillageDirectory::find($data['village_directory_id'] ?? null);
                        if (! $kelurahan) {
                            Notification::make()->danger()->title('Kelurahan tujuan tidak ditemukan')->send();

                            return;
                        }

                        try {
                            $transferService->transferToKelurahan($record, $kelurahan);
                            Notification::make()
                                ->success()
                                ->title('Pegawai berhasil dipindahkan')
                                ->body("{$record->name} telah dipindahkan ke Kelurahan {$kelurahan->name}.")
                                ->send();
                        } catch (RuntimeException $e) {
                            Notification::make()
                                ->danger()
                                ->title('Pemindahan pegawai gagal')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
