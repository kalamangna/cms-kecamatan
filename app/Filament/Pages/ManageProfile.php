<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor;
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
                            ->columns(['default' => 1, 'md' => 2])
                            ->components([
                                RichEditor::make('village_history')->label('Sejarah Kecamatan')
                                    ->columnSpanFull(),
                                TextInput::make('village_vision')->label('Visi Kecamatan')
                                    ->columnSpanFull(),
                                RichEditor::make('village_mission')->label('Misi Kecamatan')
                                    ->columnSpanFull(),
                            ]),
                        Tabs\Tab::make('Karakteristik & Wilayah')
                            ->icon('heroicon-o-globe-asia-australia')
                            ->columns(['default' => 1, 'md' => 2])
                            ->components([
                                TextInput::make('village_area')
                                    ->label('Luas Wilayah')
                                    ->suffix('km²')
                                    ->helperText('Dalam km², gunakan koma untuk desimal (contoh: 12,5).')
                                    ->rule('regex:/^\d+([.,]\d+)?$/')
                                    ->validationMessages([
                                        'regex' => 'Luas wilayah harus berupa angka (contoh: 12,5).',
                                    ])
                                    ->extraInputAttributes(['inputmode' => 'decimal'])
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

        if (isset($data['village_area']) && is_string($data['village_area'])) {
            $area = trim($data['village_area']);
            $data['village_area'] = $area !== '' ? str_replace('.', ',', $area) : null;
        }

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Notification::make()
            ->success()
            ->title('Profil kecamatan tersimpan')
            ->body('Profil, sejarah, dan karakteristik wilayah kecamatan berhasil disimpan.')
            ->send();
    }
}
