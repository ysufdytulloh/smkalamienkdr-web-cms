<?php

namespace App\Filament\Resources\AcademicYearResource\RelationManagers;

use App\Models\AcademicYear;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * Kelola gelombang pendaftaran dari dalam halaman Tahun Ajaran. Sebelum ini,
 * gelombang cuma bisa dibuat lewat tinker/seeder — celah yang dicatat di rencana
 * Tahap 2 sebagai di luar cakupan spesifikasi, tapi tetap perlu ditutup supaya
 * panitia benar-benar bisa membuka tahun ajaran baru dari panel tanpa bantuan developer.
 */
class RegistrationWavesRelationManager extends RelationManager
{
    protected static string $relationship = 'registrationWaves';

    protected static ?string $title = 'Gelombang Pendaftaran';

    protected static ?string $modelLabel = 'Gelombang';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Gelombang')
                ->placeholder('Contoh: Gelombang 1')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            Forms\Components\DatePicker::make('start_date')
                ->label('Tanggal Mulai')
                ->required()
                ->displayFormat('d/m/Y'),

            Forms\Components\DatePicker::make('end_date')
                ->label('Tanggal Berakhir')
                ->required()
                ->displayFormat('d/m/Y')
                ->afterOrEqual('start_date'),

            Forms\Components\TextInput::make('quota')
                ->label('Kuota')
                ->numeric()
                ->minValue(0)
                ->default(0)
                ->required(),

            Forms\Components\Toggle::make('is_active')
                ->label('Aktif?')
                ->helperText('Gelombang nonaktif tetap tersimpan tapi disembunyikan dari halaman SPMB publik.')
                ->default(true),
        ]);
    }

    public function table(Table $table): Table
    {
        /** @var AcademicYear $tahun */
        $tahun = $this->getOwnerRecord();

        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('start_date')
                    ->label('Mulai')
                    ->date('d M Y'),

                Tables\Columns\TextColumn::make('end_date')
                    ->label('Berakhir')
                    ->date('d M Y'),

                Tables\Columns\TextColumn::make('quota')
                    ->label('Kuota')
                    ->alignCenter(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                Tables\Columns\TextColumn::make('registrants_count')
                    ->label('Pendaftar')
                    ->counts('registrants')
                    ->badge()
                    ->color('primary'),
            ])
            ->defaultSort('start_date')
            ->headerActions([
                // Tahun terkunci hanya-baca — sama seperti pendaftar (lihat
                // RegistrantResource), tombol tambah disembunyikan bukan dinonaktifkan,
                // supaya alasannya jelas tanpa perlu tooltip.
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Gelombang')
                    ->visible(fn () => ! $tahun->terkunci()),
            ])
            ->actions([
                // Dibungkus ActionGroup (menu ⋮) supaya gayanya sama dengan tabel
                // Data Pendaftar dan tabel resource lain, bukan tombol teks lepas.
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->visible(fn () => ! $tahun->terkunci()),
                    Tables\Actions\DeleteAction::make()
                        ->visible(fn () => ! $tahun->terkunci()),
                ]),
            ])
            ->bulkActions([]);
    }
}
