<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AcademicYearResource\Pages;
use App\Filament\Resources\AcademicYearResource\RelationManagers;
use App\Models\AcademicYear;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AcademicYearResource extends Resource
{
    protected static ?string $model = AcademicYear::class;

    // protected static ?string $navigationIcon    = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Tahun Ajaran';

    protected static ?string $modelLabel = 'Tahun Ajaran';

    protected static ?string $pluralModelLabel = 'Tahun Ajaran';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Data Akademik')
                ->description('Pengaturan masa aktif tahun ajaran sekolah.')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Tahun Ajaran')
                        ->placeholder('Contoh: 2025/2026')
                        ->helperText('Gunakan format penulisan tahun yang dipisah dengan garis miring.')
                        ->required()
                        ->maxLength(20)
                        ->columnSpan(1),

                    Forms\Components\DatePicker::make('start_date')
                        ->label('Tanggal Mulai')
                        ->required()
                        ->displayFormat('d/m/Y')
                        ->columnSpan(1),

                    Forms\Components\DatePicker::make('end_date')
                        ->label('Tanggal Berakhir')
                        ->required()
                        ->displayFormat('d/m/Y')
                        ->columnSpan(1),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Status Aktif?')
                        ->helperText('Tandai/nyalakan jika ini adalah tahun ajaran yang sedang berjalan saat ini.')
                        ->columnSpan(1),
                ])
                ->columns(2)
                ->columnSpan(1),

            Forms\Components\Section::make('Pengaturan SPMB')
                ->description('Kontrol pembukaan pendaftaran siswa baru untuk tahun ajaran ini.')
                ->schema([
                    Forms\Components\DatePicker::make('open_date')
                        ->label('Tanggal Buka Pendaftaran')
                        ->displayFormat('d/m/Y')
                        ->columnSpan(1),

                    Forms\Components\DatePicker::make('close_date')
                        ->label('Tanggal Tutup Pendaftaran')
                        ->displayFormat('d/m/Y')
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('kuota_total')
                        ->label('Kuota Total Penerimaan')
                        ->helperText('Kapasitas maksimal siswa baru yang akan diterima.')
                        ->required()
                        ->numeric()
                        ->default(108)
                        ->columnSpan(1),

                    Forms\Components\Toggle::make('spmb_open')
                        ->label('Buka Gerbang Pendaftaran SPMB?')
                        ->helperText('Jika dinyalakan, form pendaftaran di website akan otomatis muncul dan bisa diakses pendaftar.')
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('wa_group_link')
                        ->label('Link Grup WhatsApp SPMB')
                        ->helperText('Link grup WA yang akan dikirimkan ke pendaftar. Bisa diganti tiap tahun.')
                        ->url()
                        ->placeholder('https://chat.whatsapp.com/...')
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpan(1),

            // Sebelumnya sistem sama sekali tidak punya fitur biaya pendaftaran —
            // dibuat opsional per tahun ajaran (mati secara default) supaya sekolah
            // yang tidak memungut biaya tidak perlu mengurus ini sama sekali.
            Forms\Components\Section::make('Biaya Pendaftaran')
                ->description('Opsional. Kalau dinyalakan, formulir SPMB publik akan minta bukti transfer sebelum bisa dikirim.')
                ->schema([
                    Forms\Components\Toggle::make('wajib_bayar')
                        ->label('Pungut Biaya Pendaftaran?')
                        ->live()
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('biaya_pendaftaran')
                        ->label('Nominal Biaya')
                        ->numeric()
                        ->prefix('Rp')
                        ->required(fn (Forms\Get $get) => $get('wajib_bayar'))
                        ->visible(fn (Forms\Get $get) => $get('wajib_bayar'))
                        ->columnSpan(1),

                    Forms\Components\Textarea::make('info_rekening')
                        ->label('Info Rekening/Pembayaran')
                        ->helperText('Tampil apa adanya di formulir publik — tulis nama bank, nomor rekening, dan atas nama.')
                        ->placeholder("Contoh:\nBSI 7123456789 a.n. Yayasan Pondok Pesantren Al-Amien")
                        ->rows(3)
                        ->required(fn (Forms\Get $get) => $get('wajib_bayar'))
                        ->visible(fn (Forms\Get $get) => $get('wajib_bayar'))
                        ->columnSpan(1),
                ])
                ->columns(2)
                ->columnSpanFull(),

        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Tahun Ajaran')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('start_date')
                    ->label('Tanggal Mulai')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->label('Tanggal Berakhir')
                    ->date('d M Y'),

                TextColumn::make('kuota_total')
                    ->label('Kuota')
                    ->alignCenter(),

                // 🌟 PERBAIKAN: Mengubah IconColumn menjadi TextColumn bertipe Badge (Status Aktif)
                TextColumn::make('is_active')
                    ->label('Status TA')
                    ->alignCenter()
                    ->badge()
                    ->state(fn (AcademicYear $record): string => $record->is_active ? 'AKTIF' : 'TIDAK AKTIF')
                    ->color(fn (string $state): string => match ($state) {
                        'AKTIF' => 'success', // Badge Hijau Tebal
                        'TIDAK AKTIF' => 'gray',    // Badge Abu-abu Tebal
                    }),

                // 🌟 PERBAIKAN: Mengubah IconColumn menjadi TextColumn bertipe Badge (Status Pendaftaran)
                TextColumn::make('spmb_open')
                    ->label('Status SPMB')
                    ->alignCenter()
                    ->badge()
                    ->state(fn (AcademicYear $record): string => $record->spmb_open ? 'SPMB DIBUKA' : 'TERTUTUP')
                    ->color(fn (string $state): string => match ($state) {
                        'SPMB DIBUKA' => 'success', // Badge Hijau Tebal
                        'TERTUTUP' => 'danger',  // Badge Merah Tebal
                    }),

                TextColumn::make('registrants_count')
                    ->label('Total Pendaftar')
                    ->counts('registrants')
                    ->badge()
                    ->color('primary')
                    ->alignCenter(),

                TextColumn::make('locked_at')
                    ->label('Kunci')
                    ->alignCenter()
                    ->badge()
                    ->state(fn (AcademicYear $record): string => $record->terkunci() ? 'TERKUNCI' : 'TERBUKA')
                    ->color(fn (string $state): string => $state === 'TERKUNCI' ? 'warning' : 'gray'),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                // Tahun terkunci hanya-baca: dikunci lewat data, bukan lewat UI —
                // lihat AcademicYear::booted(), Registrant::booted(), dan
                // RegistrantDocument::booted(). Tombol ini dua langkah sebelum
                // penjagaan itu, supaya membuka/mengunci selalu jadi tindakan sadar.
                Tables\Actions\Action::make('kunci')
                    ->label('Kunci tahun')
                    ->button()
                    ->color('warning')
                    ->icon('heroicon-m-lock-closed')
                    ->visible(fn (AcademicYear $record) => ! $record->terkunci())
                    ->requiresConfirmation()
                    ->modalHeading(fn (AcademicYear $record) => "Kunci tahun ajaran {$record->name}?")
                    ->modalDescription('Seluruh pendaftar pada tahun ini akan menjadi hanya-baca: tidak bisa diubah, dihapus, atau ditambahkan berkas sampai kuncinya dibuka kembali.')
                    ->modalSubmitActionLabel('Ya, kunci')
                    ->action(fn (AcademicYear $record) => $record->update(['locked_at' => now()])),

                Tables\Actions\Action::make('bukaKunci')
                    ->label('Buka kunci')
                    ->button()
                    ->color('gray')
                    ->icon('heroicon-m-lock-open')
                    ->visible(fn (AcademicYear $record) => $record->terkunci())
                    ->requiresConfirmation()
                    ->modalHeading(fn (AcademicYear $record) => "Buka kunci tahun ajaran {$record->name}?")
                    ->modalDescription('Data pendaftar tahun ini bisa diubah dan dihapus lagi setelah kuncinya dibuka.')
                    ->modalSubmitActionLabel('Ya, buka')
                    ->action(fn (AcademicYear $record) => $record->update(['locked_at' => null])),

                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->button()
                    ->color('danger')
                    ->icon('heroicon-m-trash')
                    ->visible(fn (AcademicYear $record) => ! $record->terkunci())
                    ->requiresConfirmation(),
            ])
            ->bulkActions([

            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\RegistrationWavesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAcademicYears::route('/'),
            'create' => Pages\CreateAcademicYear::route('/create'),
            'edit' => Pages\EditAcademicYear::route('/{record}/edit'),
        ];
    }
}
