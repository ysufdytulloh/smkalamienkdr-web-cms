<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

/**
 * Sebelumnya halaman ini cuma cangkang kosong (view-nya cuma
 * <x-filament-panels::page></x-filament-panels::page>, tanpa form apapun) —
 * jadi semua SiteSetting (alamat, kontak, data kop surat resmi seperti NPSN
 * dan nama kepala sekolah) cuma bisa diubah lewat tinker, admin tidak punya
 * UI sama sekali. Halaman ini isi form-nya, pola sama seperti SpmbSettings.php
 * (form Livewire dengan statePath('data'), bukan Eloquent form biasa —
 * SiteSetting itu tabel key-value, bukan satu baris model tunggal).
 */
class ManageSiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'CMS Web Sekolah';

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $title = 'Pengaturan Situs';

    protected static ?int $navigationSort = 99;

    protected static string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(
            SiteSetting::pluck('value', 'key')->toArray()
        );
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identitas Sekolah')
                    ->schema([
                        Forms\Components\TextInput::make('nama_sekolah')
                            ->label('Nama Sekolah')
                            ->required()
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('yayasan')
                            ->label('Nama Yayasan')
                            ->helperText('Tampil kecil di atas nama sekolah pada kop surat.')
                            ->columnSpan(1),
                        Forms\Components\Textarea::make('address')
                            ->label('Alamat')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Data Resmi untuk Kop Surat')
                    ->description('Dipakai otomatis di formulir pendaftaran, daftar hadir, pengumuman kelulusan, dan surat keterangan diterima.')
                    ->schema([
                        Forms\Components\TextInput::make('nss')
                            ->label('NSS')
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('npsn')
                            ->label('NPSN')
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('akreditasi')
                            ->label('Status Akreditasi')
                            ->maxLength(2)
                            ->placeholder('B')
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('kepala_sekolah_nama')
                            ->label('Nama Kepala Sekolah')
                            ->helperText('Dipakai sebagai nama penanda tangan di surat resmi.')
                            ->columnSpan(1),
                        Forms\Components\Textarea::make('konsentrasi_keahlian')
                            ->label('Konsentrasi Keahlian')
                            ->helperText('Daftar jurusan dipisah koma, tampil di kop surat.')
                            ->rows(2)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('alamat_kop')
                            ->label('Alamat Versi Kop Surat')
                            ->helperText('Versi ringkas alamat khusus buat kop surat resmi — boleh beda dari Alamat di atas (yang dipakai halaman Kontak). Kosongkan untuk pakai Alamat biasa.')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Kontak & Media Sosial')
                    ->schema([
                        Forms\Components\TextInput::make('phone')
                            ->label('Telepon')
                            ->tel()
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('whatsapp')
                            ->label('Nomor WhatsApp')
                            ->tel()
                            ->helperText('Format bebas, tampil di halaman Kontak.')
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('website')
                            ->label('Website')
                            ->url()
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('instagram_url')
                            ->label('Instagram')
                            ->url()
                            ->columnSpan(1),
                        Forms\Components\Textarea::make('map_embed_url')
                            ->label('Link Embed Google Maps')
                            ->helperText('Kosongkan agar peta di halaman Kontak otomatis dibuat dari Alamat di atas.')
                            ->rows(2)
                            ->columnSpan(1),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            SiteSetting::set($key, $value);
        }

        Notification::make()
            ->title('Pengaturan situs berhasil disimpan.')
            ->success()
            ->send();
    }
}
