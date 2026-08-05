<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RegistrantResource\Pages;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;

class RegistrantResource extends Resource
{
    protected static ?string $model = Registrant::class;
    
    // protected static ?string $navigationIcon   = 'heroicon-o-users';
    protected static ?string $navigationGroup  = 'Manajemen SPMB';
    protected static ?string $navigationLabel  = 'Data Pendaftar';
    protected static ?string $modelLabel       = 'Pendaftar';
    protected static ?string $pluralModelLabel = 'Data Pendaftar';
    protected static ?int    $navigationSort   = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Wizard::make([

                // ── Step 1: Data Diri Siswa ───────────────────
                Forms\Components\Wizard\Step::make('Data Diri Siswa')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Tahun Ajaran')
                            ->options(fn () => AcademicYear::orderByDesc('name')->pluck('name', 'id'))
                            ->required()
                            ->placeholder('Pilih salah satu opsi')
                            ->columnSpan(1),

                        Forms\Components\Select::make('program_id')
                            ->label('Pilihan Jurusan')
                            ->options(fn () => Program::where('is_active', true)->orderBy('order')->pluck('name', 'id'))
                            ->required()
                            ->placeholder('Pilih salah satu opsi')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('nama_lengkap')
                            ->label('Nama Lengkap Siswa')
                            ->placeholder('NAMA LENGKAP SESUAI IJAZAH')
                            ->helperText('Nama harus menggunakan HURUF KAPITAL.')
                            ->required()
                            ->maxLength(100)
                            ->extraInputAttributes([
                                'style' => 'text-transform: uppercase',
                                'oninput' => 'this.value = this.value.toUpperCase()',
                            ])
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('nisn')
                            ->label('NISN')
                            ->placeholder('Contoh: 0012345678')
                            ->maxLength(10)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('tempat_lahir')
                            ->label('Tempat Lahir')
                            ->required()
                            ->maxLength(50)
                            ->columnSpan(1),

                        Forms\Components\DatePicker::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->required()
                            ->displayFormat('d/m/Y')
                            ->columnSpan(1),

                        Forms\Components\Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options(['L' => 'LAKI-LAKI', 'P' => 'PEREMPUAN'])
                            ->required()
                            ->placeholder('Pilih salah satu opsi')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('anak_ke')
                            ->label('Anak Ke-')
                            ->numeric()
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('nik')
                            ->label('NIK Siswa')
                            ->maxLength(16)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('no_kk')
                            ->label('Nomor KK')
                            ->maxLength(16)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('no_akta')
                            ->label('No. Akta Kelahiran')
                            ->maxLength(50)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('asal_sekolah')
                            ->label('Asal SMP/MTs')
                            ->required()
                            ->maxLength(100)
                            ->extraInputAttributes([
                                'style' => 'text-transform: uppercase',
                                'oninput' => 'this.value = this.value.toUpperCase()',
                            ])
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('tahun_lulus')
                            ->label('Tahun Lulus')
                            ->numeric()
                            ->maxLength(4)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('no_hp')
                            ->label('No. HP/WA Siswa')
                            ->required()
                            ->prefix('+62')
                            ->placeholder('8xxxxxxxxxx')
                            ->helperText('Ketik tanpa angka 0 di depan.')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('email')
                            ->label('Email Pendaftar')
                            ->email()
                            ->maxLength(100)
                            ->columnSpan(1),

                        Forms\Components\Textarea::make('alamat')
                            ->label('Alamat Siswa (sesuai KK)')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('prestasi')
                            ->label('Catatan Prestasi')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),

                // ── Step 2: Data Orang Tua ────────────────────
                Forms\Components\Wizard\Step::make('Data Orang Tua')
                    ->icon('heroicon-o-user-group')
                    ->schema([
                        Forms\Components\Fieldset::make('Data Ibu Kandung')
                            ->schema([
                                Forms\Components\TextInput::make('nama_ibu')
                                    ->label('Nama Ibu Kandung')
                                    ->required()
                                    ->maxLength(100)
                                    ->extraInputAttributes([
                                        'style' => 'text-transform: uppercase',
                                        'oninput' => 'this.value = this.value.toUpperCase()',
                                    ])
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('nik_ibu')
                                    ->label('NIK Ibu')
                                    ->maxLength(16)
                                    ->columnSpan(1),

                                Forms\Components\Select::make('pendidikan_ibu')
                                    ->label('Pendidikan Ibu')
                                    ->options(['SD'=>'SD','SMP'=>'SMP','SMA'=>'SMA','D3'=>'D3','S1'=>'S1','S2'=>'S2','S3'=>'S3'])
                                    ->placeholder('Pilih salah satu opsi')
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('pekerjaan_ibu')
                                    ->label('Pekerjaan Ibu')
                                    ->maxLength(50)
                                    ->columnSpan(1),
                            ])
                            ->columns(2)
                            ->columnSpanFull(),

                        Forms\Components\Fieldset::make('Data Ayah Kandung')
                            ->schema([
                                Forms\Components\TextInput::make('nama_ayah')
                                    ->label('Nama Ayah Kandung')
                                    ->required()
                                    ->maxLength(100)
                                    ->extraInputAttributes([
                                        'style' => 'text-transform: uppercase',
                                        'oninput' => 'this.value = this.value.toUpperCase()',
                                    ])
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('nik_ayah')
                                    ->label('NIK Ayah')
                                    ->maxLength(16)
                                    ->columnSpan(1),

                                Forms\Components\Select::make('pendidikan_ayah')
                                    ->label('Pendidikan Ayah')
                                    ->options(['SD'=>'SD','SMP'=>'SMP','SMA'=>'SMA','D3'=>'D3','S1'=>'S1','S2'=>'S2','S3'=>'S3'])
                                    ->placeholder('Pilih salah satu opsi')
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('pekerjaan_ayah')
                                    ->label('Pekerjaan Ayah')
                                    ->maxLength(50)
                                    ->columnSpan(1),
                            ])
                            ->columns(2)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('no_hp_ortu')
                            ->label('No. HP Aktif Orang Tua')
                            ->required()
                            ->prefix('+62')
                            ->placeholder('8xxxxxxxxxx')
                            ->columnSpan(1),

                        Forms\Components\Select::make('penghasilan_ortu')
                            ->label('Penghasilan Orang Tua')
                            ->options([
                                '<500rb'    => 'Di bawah Rp 500.000',
                                '500rb-1jt' => 'Rp 500.000 – Rp 1.000.000',
                                '1jt-3jt'   => 'Rp 1.000.000 – Rp 3.000.000',
                                '>3jt'      => 'Di atas Rp 3.000.000',
                            ])
                            ->placeholder('Pilih salah satu opsi')
                            ->columnSpan(1),

                        Forms\Components\Textarea::make('alamat_ortu')
                            ->label('Alamat Orang Tua/Wali')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),

                // ── Step 3: Dokumen Unggahan ──────────────────
                Forms\Components\Wizard\Step::make('Dokumen Unggahan')
                    ->icon('heroicon-o-document-check')
                    ->schema([
                        Forms\Components\Section::make('Verifikasi Berkas Pendaftaran')
                            ->description('Preview dokumen akan tampil otomatis. Jika berkas buram/salah, Anda dapat langsung mengunggah file pengganti di bawah masing-masing preview.')
                            ->schema([
                                Forms\Components\FileUpload::make('doc_akta')
                                    ->label('1. AKTA KELAHIRAN')
                                    ->helperText('Belum ada file yang diunggah.')
                                    ->acceptedFileTypes(['image/jpeg','image/png','application/pdf'])
                                    ->maxSize(1024)
                                    ->disk('public')
                                    ->directory('spmb/akta')
                                    ->columnSpan(1),

                                Forms\Components\FileUpload::make('doc_kk')
                                    ->label('2. KARTU KELUARGA')
                                    ->helperText('Belum ada file yang diunggah.')
                                    ->acceptedFileTypes(['image/jpeg','image/png','application/pdf'])
                                    ->maxSize(1024)
                                    ->disk('public')
                                    ->directory('spmb/kk')
                                    ->columnSpan(1),

                                Forms\Components\FileUpload::make('doc_ktp_ortu')
                                    ->label('3. KTP ORANG TUA')
                                    ->helperText('Belum ada file yang diunggah.')
                                    ->acceptedFileTypes(['image/jpeg','image/png','application/pdf'])
                                    ->maxSize(1024)
                                    ->disk('public')
                                    ->directory('spmb/ktp-ortu')
                                    ->columnSpan(1),

                                Forms\Components\FileUpload::make('doc_foto')
                                    ->label('4. PAS PHOTO')
                                    ->helperText('Belum ada file yang diunggah.')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg','image/png'])
                                    ->maxSize(1024)
                                    ->disk('public')
                                    ->directory('spmb/foto')
                                    ->columnSpan(1),

                                Forms\Components\FileUpload::make('doc_skl')
                                    ->label('5. SKL (Surat Keterangan Lulus)')
                                    ->helperText('Belum ada file yang diunggah.')
                                    ->acceptedFileTypes(['image/jpeg','image/png','application/pdf'])
                                    ->maxSize(1024)
                                    ->disk('public')
                                    ->directory('spmb/skl')
                                    ->columnSpan(1),

                                Forms\Components\FileUpload::make('doc_dtks')
                                    ->label('6. SCAN KIP/PKH (Jika Ada)')
                                    ->helperText('Opsional. Maks. 5 file.')
                                    ->acceptedFileTypes(['image/jpeg','image/png','application/pdf'])
                                    ->maxSize(1024)
                                    ->multiple()
                                    ->maxFiles(5)
                                    ->disk('public')
                                    ->directory('spmb/dtks')
                                    ->columnSpan(1),
                            ])
                            ->columns(2),
                    ]),

                // ── Step 4: Status & Verifikasi ───────────────
                Forms\Components\Wizard\Step::make('Status & Verifikasi')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status Pendaftaran')
                            ->options(Registrant::statusOptions())
                            ->required()
                            ->default('pending')
                            ->placeholder('Pilih salah satu opsi')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('nilai_seleksi')
                            ->label('Nilai Seleksi')
                            ->numeric()
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('peringkat')
                            ->label('Peringkat')
                            ->numeric()
                            ->columnSpan(1),

                        Forms\Components\Textarea::make('catatan_admin')
                            ->label('Catatan Internal Admin')
                            ->rows(4)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('alasan_ditolak')
                            ->label('Alasan Ditolak (Jika Rejected)')
                            ->rows(4)
                            ->columnSpanFull(),

                        Forms\Components\Fieldset::make('Log Sistem')
                            ->schema([
                                Forms\Components\Placeholder::make('verified_at')
                                    ->label('Waktu Verifikasi')
                                    ->content(fn ($record) => $record?->verified_at?->format('d M Y H:i') ?? '-')
                                    ->columnSpan(1),

                                Forms\Components\Placeholder::make('accepted_at')
                                    ->label('Waktu Diterima')
                                    ->content(fn ($record) => $record?->accepted_at?->format('d M Y H:i') ?? '-')
                                    ->columnSpan(1),

                                Forms\Components\Placeholder::make('rejected_at')
                                    ->label('Waktu Ditolak')
                                    ->content(fn ($record) => $record?->rejected_at?->format('d M Y H:i') ?? '-')
                                    ->columnSpan(1),

                                Forms\Components\Placeholder::make('wa_sent_at')
                                    ->label('Log WA Terkirim')
                                    ->content(fn ($record) => $record?->wa_sent_at?->format('d M Y H:i') ?? '-')
                                    ->columnSpan(1),

                                Forms\Components\Placeholder::make('email_sent_at')
                                    ->label('Log Email Terkirim')
                                    ->content(fn ($record) => $record?->email_sent_at?->format('d M Y H:i') ?? '-')
                                    ->columnSpan(1),
                            ])
                            ->columns(3)
                            ->columnSpanFull(),
                    ])->columns(3),

            ])
            ->columnSpanFull()
            ->skippable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('registration_code')
                    ->label('Kode')
                    ->searchable()
                    ->copyable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('academicYear.name')
                    ->label('Tahun Ajaran')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('program.code')
                    ->label('Jurusan')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->label('JK')
                    ->formatStateUsing(fn ($state) => $state === 'L' ? 'L' : 'P')
                    ->badge()
                    ->color(fn ($state) => $state === 'L' ? 'info' : 'success')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'pending'  => 'warning',
                        'verified' => 'info',
                        'accepted' => 'success',
                        'rejected' => 'danger',
                        default    => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => Registrant::statusOptions()[$state] ?? $state),

                Tables\Columns\TextColumn::make('submitted_at')
                    ->label('Tanggal Daftar')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->label('Tahun Ajaran')
                    ->options(fn () => AcademicYear::orderByDesc('name')->pluck('name', 'id'))
                    ->placeholder('Semua'),

                Tables\Filters\SelectFilter::make('program_id')
                    ->label('Jurusan')
                    ->options(fn () => Program::where('is_active', true)->orderBy('order')->pluck('name', 'id'))
                    ->placeholder('Semua'),

                Tables\Filters\SelectFilter::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options(['L' => 'LAKI-LAKI', 'P' => 'PEREMPUAN'])
                    ->placeholder('Semua'),

                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(Registrant::statusOptions())
                    ->placeholder('Semua'),
            ])
            ->filtersLayout(FiltersLayout::AboveContent)
            ->filtersFormColumns(4)
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('verify')
                        ->label('Tandai Terverifikasi')
                        ->icon('heroicon-o-check-circle')
                        ->color('info')
                        ->visible(fn ($record) => $record->status === 'pending')
                        ->requiresConfirmation()
                        ->action(fn ($record) => $record->update([
                            'status'      => 'verified',
                            'verified_at' => now(),
                        ])),
                    Tables\Actions\Action::make('accept')
                        ->label('Tandai Diterima')
                        ->icon('heroicon-o-check-badge')
                        ->color('success')
                        ->visible(fn ($record) => $record->status === 'verified')
                        ->requiresConfirmation()
                        ->action(fn ($record) => $record->update([
                            'status'      => 'accepted',
                            'accepted_at' => now(),
                        ])),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Tidak ada data yang ditemukan')
            ->emptyStateIcon('heroicon-o-x-circle');
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListRegistrants::route('/'),
            'create' => Pages\CreateRegistrant::route('/create'),
            'edit'   => Pages\EditRegistrant::route('/{record}/edit'),
            'view'   => Pages\ViewRegistrant::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'pending')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
