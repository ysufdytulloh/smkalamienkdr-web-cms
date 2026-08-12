<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RegistrantResource\Pages;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\Registrant;
use App\Models\SiteSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class RegistrantResource extends Resource
{
    protected static ?string $model = Registrant::class;

    /**
     * Peta nama field form ke nilai kolom `type` pada tabel registrant_documents.
     * Sengaja identik dengan SpmbController::DOC_TYPES supaya berkas yang diunggah
     * petugas dan yang diunggah calon siswa tersimpan di tempat yang sama.
     */
    public const DOC_TYPES = [
        'doc_akta' => 'akta',
        'doc_kk' => 'kk',
        'doc_ktp_ortu' => 'ktp_ortu',
        'doc_foto' => 'foto',
        'doc_skl' => 'skl',
        'doc_dtks' => 'dtks',
        'doc_bukti_bayar' => 'bukti_bayar',
    ];

    /** Field yang boleh berisi lebih dari satu berkas. */
    public const DOC_MULTIPLE = ['doc_dtks'];

    // protected static ?string $navigationIcon   = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Manajemen SPMB';

    protected static ?string $navigationLabel = 'Data Pendaftar';

    protected static ?string $modelLabel = 'Pendaftar';

    protected static ?string $pluralModelLabel = 'Data Pendaftar';

    protected static ?int $navigationSort = 1;

    /**
     * Satu kolom unggah berkas verifikasi.
     *
     * Berkas pendaftar tidak disimpan sebagai kolom di tabel `registrants`, melainkan
     * sebagai baris di `registrant_documents`. Field doc_* di sini hanya perantara:
     * diisi ulang saat form dimuat (mutateFormDataBeforeFill) dan dipindahkan ke relasi
     * setelah record tersimpan (afterCreate/afterSave) oleh halaman Create/Edit.
     */
    protected static function berkas(string $field, string $label): Forms\Components\FileUpload
    {
        $type = static::DOC_TYPES[$field];

        return Forms\Components\FileUpload::make($field)
            ->label($label)
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->maxSize(1024)
            ->disk('spmb')
            // Disk 'spmb' bertipe private dan disk 'local' tidak mendukung temporaryUrl().
            // ->previewable(false) mencegah Filament mencoba menampilkan thumbnail lewat
            // URL yang toh tidak akan pernah bisa diakses — berkas tetap terunggah dan
            // tercatat normal, hanya pratinjaunya diganti nama berkas saja.
            ->visibility('private')
            ->previewable(false)
            // Folder mengikuti pola formulir publik: spmb/{tahun ajaran}/{kode pendaftaran}.
            // Saat petugas membuat pendaftar baru, kode belum ada, jadi berkas ditampung
            // di folder khusus agar tetap rapi dan mudah ditelusuri.
            ->directory(fn (?Registrant $record) => $record?->registration_code
                ? 'spmb/'.($record->academicYear?->name ?? 'lainnya').'/'.$record->registration_code
                : 'spmb/unggahan-petugas/'.now()->format('Y-m'))
            ->getUploadedFileNameForStorageUsing(
                fn ($file, ?Registrant $record) => Str::slug($record?->nama_lengkap ?: 'pendaftar')
                    .'-'.$type
                    .(in_array($field, static::DOC_MULTIPLE, true) ? '-'.Str::lower(Str::random(5)) : '')
                    .'.'.$file->getClientOriginalExtension()
            )
            ->columnSpan(1);
    }

    /** Isi field doc_* pada form dari relasi documents milik pendaftar. */
    public static function isiBerkasKeForm(Registrant $record, array $data): array
    {
        $perType = $record->documents()->get()->groupBy('type');

        foreach (static::DOC_TYPES as $field => $type) {
            $paths = $perType->get($type)?->pluck('file_path')->values()->all() ?? [];

            $data[$field] = in_array($field, static::DOC_MULTIPLE, true)
                ? $paths
                : ($paths[0] ?? null);
        }

        return $data;
    }

    /** Buang key doc_* dari data yang akan diteruskan ke model (bukan kolom tabel). */
    public static function pisahkanBerkas(array $data): array
    {
        return Arr::except($data, array_keys(static::DOC_TYPES));
    }

    /** Simpan path hasil unggah ke registrant_documents; berkas yang dilepas ikut dihapus. */
    public static function simpanBerkasDariForm(Registrant $record, array $data): void
    {
        foreach (static::DOC_TYPES as $field => $type) {
            if (! array_key_exists($field, $data)) {
                continue;
            }

            $paths = array_values(array_filter(Arr::wrap($data[$field])));

            foreach ($record->documents()->where('type', $type)->get() as $lama) {
                if (! in_array($lama->file_path, $paths, true)) {
                    Storage::disk('spmb')->delete($lama->file_path);
                    $lama->delete();
                }
            }

            foreach ($paths as $path) {
                $record->documents()->firstOrCreate(
                    ['type' => $type, 'file_path' => $path],
                    ['original_name' => basename($path)],
                );
            }
        }
    }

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
                            // Model tetap mengubah ke huruf kapital saat disimpan; ini hanya
                            // supaya tampilan saat mengetik sama dengan yang nanti tersimpan.
                            ->extraInputAttributes([
                                'oninput' => 'this.value = this.value.toUpperCase()',
                            ])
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
                                    ->options(['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'D3' => 'D3', 'S1' => 'S1', 'S2' => 'S2', 'S3' => 'S3'])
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
                                    ->options(['SD' => 'SD', 'SMP' => 'SMP', 'SMA' => 'SMA', 'D3' => 'D3', 'S1' => 'S1', 'S2' => 'S2', 'S3' => 'S3'])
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
                                '<500rb' => 'Di bawah Rp 500.000',
                                '500rb-1jt' => 'Rp 500.000 – Rp 1.000.000',
                                '1jt-3jt' => 'Rp 1.000.000 – Rp 3.000.000',
                                '>3jt' => 'Di atas Rp 3.000.000',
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
                            ->description('Berkas yang diunggah calon siswa lewat formulir SPMB online langsung tampil di sini. Jika ada yang buram atau salah, unggah file pengganti — file lama otomatis dihapus.')
                            ->schema([
                                static::berkas('doc_akta', '1. AKTA KELAHIRAN'),
                                static::berkas('doc_kk', '2. KARTU KELUARGA'),
                                static::berkas('doc_ktp_ortu', '3. KTP ORANG TUA'),
                                static::berkas('doc_foto', '4. PAS PHOTO')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png']),
                                static::berkas('doc_skl', '5. SKL (Surat Keterangan Lulus)'),
                                static::berkas('doc_dtks', '6. SCAN KIP/PKH (Jika Ada)')
                                    ->helperText('Opsional. Maks. 5 file. Dipakai untuk pertimbangan keringanan biaya.')
                                    ->multiple()
                                    ->maxFiles(5),
                                static::berkas('doc_bukti_bayar', '7. BUKTI PEMBAYARAN')
                                    ->helperText('Cuma diminta di formulir publik kalau tahun ajarannya mewajibkan biaya pendaftaran (lihat Pengaturan SPMB > Biaya Pendaftaran).'),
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

                        // Riwayat perubahan status — dicatat otomatis oleh
                        // App\Observers\RegistrantObserver setiap kali kolom status
                        // berubah, bukan diisi manual. Lihat spesifikasi §2.2.
                        Forms\Components\Placeholder::make('riwayat_status')
                            ->label('Riwayat Perubahan Status')
                            ->content(function (?Registrant $record) {
                                if (! $record) {
                                    return '-';
                                }

                                $logs = $record->statusLogs()->with('user')->get();
                                if ($logs->isEmpty()) {
                                    return 'Belum ada perubahan status.';
                                }

                                $baris = $logs->map(function ($log) {
                                    $dari = Registrant::statusOptions()[$log->dari] ?? ($log->dari ?? '(baru dibuat)');
                                    $ke = Registrant::statusOptions()[$log->ke] ?? $log->ke;
                                    $oleh = $log->user?->name ?? 'Sistem';
                                    $waktu = $log->created_at?->format('d M Y H:i');

                                    return "{$dari} → {$ke} oleh {$oleh}, {$waktu}";
                                });

                                return new HtmlString(
                                    $baris->map(fn ($b) => '<div>'.e($b).'</div>')->implode('')
                                );
                            })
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

                Tables\Columns\IconColumn::make('academicYear.locked_at')
                    ->label('Kunci')
                    ->alignCenter()
                    ->icon(fn ($record) => $record->academicYear?->terkunci() ? 'heroicon-m-lock-closed' : null)
                    ->color('warning')
                    ->tooltip(fn ($record) => $record->academicYear?->terkunci()
                        ? "Tahun {$record->academicYear->name} terkunci — hanya-baca"
                        : null),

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
                        'pending' => 'warning',
                        'verified' => 'info',
                        'accepted' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => Registrant::statusOptions()[$state] ?? $state),

                Tables\Columns\TextColumn::make('submitted_at')
                    ->label('Tanggal Daftar')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            // Sebelumnya baris tabel tidak bisa diklik sama sekali — satu-satunya
            // cara membuka data pendaftar adalah lewat menu ⋮ di ujung baris, yang
            // tidak kelihatan seperti bisa diklik. Sekarang klik di mana pun pada
            // baris langsung membuka halaman Lihat Pendaftar (data tetap bisa
            // diubah dari sana lewat tombol Ubah, atau Tandai Terverifikasi/
            // Diterima/Tolak — lihat ViewRegistrant::getHeaderActions()).
            ->recordUrl(fn (Registrant $record) => static::getUrl('view', ['record' => $record]))
            ->filters([
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->label('Tahun Ajaran')
                    ->options(fn () => AcademicYear::orderByDesc('name')->pluck('name', 'id'))
                    ->default(fn () => AcademicYear::where('is_active', true)->value('id'))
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
                    // ViewAction dibiarkan selalu tampil — melihat data pendaftar dari
                    // tahun terkunci tetap sah, hanya mengubahnya yang ditolak.
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make()
                        ->visible(fn ($record) => ! $record->academicYear?->terkunci()),
                    // Mencetak bukan mengubah data — sengaja tidak disembunyikan untuk
                    // pendaftar tahun terkunci, konsisten dengan ViewAction di atas.
                    Tables\Actions\Action::make('cetakFormulir')
                        ->label('Cetak Formulir')
                        ->icon('heroicon-o-document-text')
                        ->color('gray')
                        ->action(function (Registrant $record) {
                            $pdf = Pdf::loadView('spmb.cetak.formulir-pendaftaran', [
                                'p' => $record,
                                'namaSekolah' => SiteSetting::get('nama_sekolah', 'SMK Al-Amien Kediri'),
                                'alamatSekolah' => SiteSetting::get('address'),
                            ])->setPaper('a4', 'portrait');

                            return response()->streamDownload(
                                fn () => print ($pdf->output()),
                                'formulir-'.$record->registration_code.'.pdf',
                                ['Content-Type' => 'application/pdf'],
                            );
                        }),
                    // Sebelumnya cuma ada "Pengumuman Kelulusan" (daftar nama per
                    // jurusan, dicetak sekali di halaman Cetak Dokumen) — tidak ada
                    // surat resmi PERSONAL per siswa diterima untuk keperluan
                    // administrasi lain (pindah sekolah asal, KIP, dst).
                    Tables\Actions\Action::make('cetakSuratDiterima')
                        ->label('Cetak Surat Diterima')
                        ->icon('heroicon-o-academic-cap')
                        ->color('success')
                        ->visible(fn ($record) => $record->status === 'accepted')
                        ->form([
                            Forms\Components\TextInput::make('nomor_surat')
                                ->label('Nomor Surat')
                                ->required()
                                ->placeholder('114/SMK-AAM/SKD/I/2026'),
                        ])
                        ->action(function (Registrant $record, array $data) {
                            $pdf = Pdf::loadView('spmb.cetak.surat-diterima', [
                                'p' => $record,
                                'nomorSurat' => $data['nomor_surat'],
                                'namaSekolah' => SiteSetting::get('nama_sekolah', 'SMK Al-Amien Kediri'),
                                'alamatSekolah' => SiteSetting::get('address'),
                            ])->setPaper('a4', 'portrait');

                            return response()->streamDownload(
                                fn () => print ($pdf->output()),
                                'surat-diterima-'.$record->registration_code.'.pdf',
                                ['Content-Type' => 'application/pdf'],
                            );
                        }),
                    Tables\Actions\Action::make('verify')
                        ->label('Tandai Terverifikasi')
                        ->icon('heroicon-o-check-circle')
                        ->color('info')
                        ->visible(fn ($record) => $record->status === 'pending' && ! $record->academicYear?->terkunci())
                        ->requiresConfirmation()
                        ->action(fn ($record) => $record->update([
                            'status' => 'verified',
                            'verified_at' => now(),
                        ])),
                    Tables\Actions\Action::make('accept')
                        ->label('Tandai Diterima')
                        ->icon('heroicon-o-check-badge')
                        ->color('success')
                        ->visible(fn ($record) => $record->status === 'verified' && ! $record->academicYear?->terkunci())
                        ->requiresConfirmation()
                        // Bukan penghalang keras — kuota bisa saja sengaja dilewati
                        // sekolah (misalnya kelas tambahan). Cuma peringatan supaya
                        // admin sadar sebelum klik, bukan baru tahu belakangan.
                        ->modalDescription(function ($record) {
                            $diterima = $record->program?->acceptedCount($record->academic_year_id) ?? 0;
                            $kuota = $record->program?->quota;

                            if (! $kuota || $diterima < $kuota) {
                                return null;
                            }

                            return "Perhatian: jurusan {$record->program->name} sudah menerima {$diterima} dari kuota {$kuota} siswa tahun ini.";
                        })
                        ->action(fn ($record) => $record->update([
                            'status' => 'accepted',
                            'accepted_at' => now(),
                        ])),
                    // Sebelumnya menolak pendaftar cuma bisa lewat form Edit (ubah
                    // dropdown status manual) — tidak ada aksi cepat sama sekali.
                    Tables\Actions\Action::make('reject')
                        ->label('Tolak Pendaftaran')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->visible(fn ($record) => in_array($record->status, ['pending', 'verified'], true) && ! $record->academicYear?->terkunci())
                        ->form([
                            Forms\Components\Textarea::make('alasan_ditolak')
                                ->label('Alasan Ditolak')
                                ->required()
                                ->rows(3)
                                ->placeholder('Contoh: Berkas Kartu Keluarga tidak terbaca, silakan unggah ulang.'),
                        ])
                        ->requiresConfirmation()
                        ->action(fn ($record, array $data) => $record->update([
                            'status' => 'rejected',
                            'rejected_at' => now(),
                            'alasan_ditolak' => $data['alasan_ditolak'],
                        ])),
                    Tables\Actions\DeleteAction::make()
                        ->visible(fn ($record) => ! $record->academicYear?->terkunci()),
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

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRegistrants::route('/'),
            'create' => Pages\CreateRegistrant::route('/create'),
            'edit' => Pages\EditRegistrant::route('/{record}/edit'),
            'view' => Pages\ViewRegistrant::route('/{record}'),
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
