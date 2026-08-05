<?php

namespace App\Filament\Pages;

use App\Models\AcademicYear;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class SpmbSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon   = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup  = 'Manajemen SPMB';
    protected static ?string $navigationLabel  = 'Pengaturan SPMB';
    protected static ?string $title            = 'Pengaturan SPMB';
    protected static ?int    $navigationSort   = 4;

    protected static string $view = 'filament.pages.spmb-settings';

    public ?array $data = [];
    public ?AcademicYear $activeYear = null;
    public bool $hasActiveYear = false;

    public function mount(): void
    {
        $this->activeYear    = AcademicYear::where('is_active', true)->first();
        $this->hasActiveYear = $this->activeYear !== null;

        if ($this->hasActiveYear) {
            $this->form->fill([
                'spmb_open'    => $this->activeYear->spmb_open,
                'open_date'    => $this->activeYear->open_date,
                'close_date'   => $this->activeYear->close_date,
                'kuota_total'  => $this->activeYear->kuota_total,
                'wa_group_link'=> $this->activeYear->wa_group_link,
            ]);
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Pengaturan SPMB — ' . ($this->activeYear?->name ?? ''))
                    ->schema([
                        Forms\Components\Toggle::make('spmb_open')
                            ->label('Buka Gerbang Pendaftaran?')
                            ->helperText('Jika aktif, form pendaftaran online di website akan terbuka.')
                            ->onIcon('heroicon-m-lock-open')
                            ->offIcon('heroicon-m-lock-closed')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('kuota_total')
                            ->label('Kuota Total Penerimaan')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->columnSpan(1),

                        Forms\Components\DatePicker::make('open_date')
                            ->label('Tanggal Buka Pendaftaran')
                            ->displayFormat('d/m/Y')
                            ->columnSpan(1),

                        Forms\Components\DatePicker::make('close_date')
                            ->label('Tanggal Tutup Pendaftaran')
                            ->displayFormat('d/m/Y')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('wa_group_link')
                            ->label('Link Grup WhatsApp')
                            ->helperText('Dikirim ke pendaftar saat pendaftaran berhasil.')
                            ->url()
                            ->placeholder('https://chat.whatsapp.com/...')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $this->activeYear?->update($data);

        Notification::make()
            ->title('Pengaturan SPMB berhasil disimpan.')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        if (! $this->hasActiveYear) return [];

        return [
            Action::make('save')
                ->label('Simpan Pengaturan')
                ->icon('heroicon-o-check')
                ->action('save'),
        ];
    }
}
