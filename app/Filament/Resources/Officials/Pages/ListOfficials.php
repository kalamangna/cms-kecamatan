<?php

namespace App\Filament\Resources\Officials\Pages;

use App\Exceptions\SimpegException;
use App\Filament\Resources\Officials\OfficialResource;
use App\Models\Kecamatan;
use App\Models\VillageDirectory;
use App\Services\OfficialTransferService;
use App\Services\SimpegService;
use App\Services\TenantContext;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Utilities\Get;
use RuntimeException;

class ListOfficials extends ListRecords
{
    protected static string $resource = OfficialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('syncSimpeg')
                ->label('Sinkronkan SIMPEG')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->visible(fn (): bool => auth()->user()?->hasRole('super_admin') ?? false)
                ->requiresConfirmation()
                ->modalHeading('Sinkronkan Data Pegawai SIMPEG?')
                ->modalDescription('Data ASN kecamatan akan diperbarui dari API SIMPEG. Data manual dan foto yang sudah diunggah tetap dipertahankan.')
                ->modalSubmitActionLabel('Sinkronkan Pegawai')
                ->action(function (SimpegService $simpegService): void {
                    $tenant = Filament::getTenant() ?? app(TenantContext::class)->get();

                    if (! $tenant instanceof Kecamatan) {
                        Notification::make()
                            ->danger()
                            ->title('Kecamatan aktif tidak ditemukan')
                            ->send();

                        return;
                    }

                    try {
                        $summary = $simpegService->syncForKecamatan($tenant);
                        Notification::make()
                            ->success()
                            ->title('Sinkronisasi SIMPEG berhasil')
                            ->body("{$summary['synced']} pegawai disinkronkan, {$summary['deactivated']} dinonaktifkan.")
                            ->send();
                    } catch (SimpegException $e) {
                        Notification::make()
                            ->danger()
                            ->title('Sinkronisasi SIMPEG gagal')
                            ->body($e->getMessage())
                            ->send();
                    }
                }),
            Action::make('manageTransferred')
                ->label('Pegawai Dipindahkan')
                ->icon('heroicon-o-arrows-right-left')
                ->color('warning')
                ->modalHeading('Kelola Pegawai Dipindahkan')
                ->modalSubmitActionLabel('Simpan Perubahan')
                ->visible(function (OfficialTransferService $transferService): bool {
                    $tenant = Filament::getTenant() ?? app(TenantContext::class)->get();

                    return $tenant instanceof Kecamatan
                        && $transferService->getTransferredNips($tenant->id) !== [];
                })
                ->form([
                    Select::make('nip')
                        ->label('Pilih Pegawai')
                        ->placeholder('Pilih Pegawai')
                        ->options(function (OfficialTransferService $transferService): array {
                            $tenant = Filament::getTenant() ?? app(TenantContext::class)->get();
                            if (! $tenant instanceof Kecamatan) {
                                return [];
                            }

                            $options = [];
                            foreach ($transferService->getTransferredNips($tenant->id) as $nip => $entry) {
                                $options[$nip] = "{$entry['name']} — Kelurahan {$entry['kelurahan_name']}";
                            }

                            return $options;
                        })
                        ->required(),
                    Radio::make('operation')
                        ->label('Tindakan')
                        ->options([
                            'return' => 'Kembalikan ke Kecamatan',
                            'move' => 'Pindahkan ke Kelurahan Lain',
                        ])
                        ->default('return')
                        ->live()
                        ->required(),
                    Select::make('target_village_directory_id')
                        ->label('Kelurahan Tujuan Baru')
                        ->placeholder('Pilih Kelurahan Tujuan')
                        ->options(fn (): array => VillageDirectory::query()
                            ->where('type', 'kelurahan')
                            ->where('is_active', true)
                            ->whereNotNull('website_url')
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->all())
                        ->visible(fn (Get $get): bool => $get('operation') === 'move')
                        ->required(fn (Get $get): bool => $get('operation') === 'move')
                        ->searchable(),
                ])
                ->action(function (array $data, OfficialTransferService $transferService): void {
                    $tenant = Filament::getTenant() ?? app(TenantContext::class)->get();
                    if (! $tenant instanceof Kecamatan) {
                        return;
                    }

                    $nip = (string) ($data['nip'] ?? '');

                    try {
                        if (($data['operation'] ?? 'return') === 'move') {
                            $target = VillageDirectory::find($data['target_village_directory_id'] ?? null);
                            if (! $target) {
                                Notification::make()->danger()->title('Kelurahan tujuan tidak ditemukan')->send();

                                return;
                            }

                            $transferService->moveBetweenKelurahans($tenant->id, $nip, $target);
                            Notification::make()
                                ->success()
                                ->title('Pegawai dipindahkan ke kelurahan baru')
                                ->body("Pegawai telah dipindahkan ke Kelurahan {$target->name}.")
                                ->send();

                            return;
                        }

                        $transferService->returnToKecamatan($tenant->id, $nip);
                        Notification::make()
                            ->success()
                            ->title('Pegawai dikembalikan ke kecamatan')
                            ->body('Pegawai telah dilepas dari kelurahan dan dipulihkan ke daftar aparatur kecamatan.')
                            ->send();
                    } catch (RuntimeException $e) {
                        Notification::make()
                            ->danger()
                            ->title('Aksi pemindahan gagal')
                            ->body($e->getMessage())
                            ->send();
                    }
                }),
            CreateAction::make(),
        ];
    }
}
