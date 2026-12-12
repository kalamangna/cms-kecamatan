<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class ManageProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|\UnitEnum|null $navigationGroup = 'Profil';

    protected static ?string $title = 'Profil Kecamatan';

    protected static ?string $navigationLabel = 'Profil Kecamatan';

    protected static ?int $navigationSort = 1;

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        $this->form->fill($settings);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Profil & Wilayah')
                    ->tabs([
                        Tabs\Tab::make('Sejarah & Visi Misi')
                            ->icon('heroicon-o-book-open')
                            ->columns(2)
                            ->components([
                                RichEditor::make('village_history')->label('Sejarah Kecamatan')
                                    ->helperText('Uraian riwayat terbentuknya kecamatan.')
                                    ->columnSpanFull(),
                                TextInput::make('village_vision')->label('Visi Kecamatan')
                                    ->placeholder('Terwujudnya kecamatan yang mandiri, sejahtera, dan berbudaya')
                                    ->helperText('Rumusan cita-cita utama pembangunan kecamatan.')
                                    ->columnSpanFull(),
                                RichEditor::make('village_mission')->label('Misi Kecamatan')
                                    ->helperText('Langkah-langkah strategis pencapaian visi.')
                                    ->columnSpanFull(),
                            ]),
                        Tabs\Tab::make('Karakteristik & Wilayah')
                            ->icon('heroicon-o-globe-asia-australia')
                            ->columns(2)
                            ->components([
                                TextInput::make('village_area')
                                    ->label('Luas Wilayah')
                                    ->placeholder('12,5')
                                    ->helperText('Luas total wilayah kecamatan.'),
                                Select::make('village_area_unit')
                                    ->label('Satuan Luas')
                                    ->placeholder('Pilih Satuan')
                                    ->helperText('Satuan pengukuran luas wilayah.')
                                    ->options([
                                        'km²' => 'km² - Kilometer Persegi',
                                        'Ha' => 'Ha - Hektar',
                                    ])
                                    ->default('km²')
                                    ->required(),
                                Select::make('village_topography')
                                    ->label('Topografi Wilayah')
                                    ->placeholder('Pilih Topografi')
                                    ->helperText('Bentuk bentang alam wilayah kecamatan.')
                                    ->options([
                                        'Dataran Rendah' => 'Dataran Rendah',
                                        'Dataran Tinggi' => 'Dataran Tinggi',
                                        'Pegunungan' => 'Pegunungan',
                                        'Perbukitan' => 'Perbukitan',
                                        'Pesisir / Pantai' => 'Pesisir atau Pantai',
                                        'Lembah' => 'Lembah',
                                        'Rawa' => 'Rawa',
                                        'Kepulauan' => 'Kepulauan',
                                    ])
                                    ->searchable()
                                    ->native(false),
                                TextInput::make('village_latitude')
                                    ->label('Latitude Pusat Peta')
                                    ->placeholder('-5.234567')
                                    ->helperText('Koordinat lintang kantor atau titik tengah kecamatan.'),
                                TextInput::make('village_longitude')
                                    ->label('Longitude Pusat Peta')
                                    ->placeholder('120.214567')
                                    ->helperText('Koordinat bujur kantor atau titik tengah kecamatan.'),
                                Textarea::make('village_geojson')
                                    ->label('Data GeoJSON Batas Kecamatan')
                                    ->rows(5)
                                    ->placeholder('{"type": "Feature", "geometry": {"type": "Polygon", "coordinates": [...]}}')
                                    ->helperText('Tempel data GeoJSON batas wilayah kecamatan dalam format WGS 84.')
                                    ->json()
                                    ->nullable()
                                    ->columnSpanFull(),
                            ]),
                    ])->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([
                    EmbeddedSchema::make('form'),
                ])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make($this->getFormActions()),
                    ]),
            ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Profil')
                ->submit('save')
                ->color('primary'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Notification::make()
            ->success()
            ->title('Berhasil')
            ->body('Profil, sejarah, dan karakteristik wilayah kecamatan berhasil disimpan.')
            ->send();
    }
}
