<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// 🌟 PENTING: Untuk merender tag HTML gambar di sidebar

class AdminPanelProvider extends PanelProvider
{
    /**
     * ── 🌟 FORCE MULTI-ICON TO FAVICON 🌟 ──
     * Memaksa seluruh menu sidebar menggunakan asset /images/favicon.ico yang kamu miliki.
     */
    public function boot(): void
    {
        Filament::serving(function () {
            $panel = Filament::getCurrentPanel();

            if ($panel) {
                foreach ($panel->getNavigationItems() as $item) {
                    // Memaksa elemen gambar menimpa space icon lama secara mutlak
                    $item->icon(new HtmlString('
                        <img src="/images/favicon.ico"
                             class="fi-sidebar-item-icon"
                             style="width: 1.25rem !important; height: 1.25rem !important; max-width: 1.25rem !important; max-height: 1.25rem !important; object-fit: contain !important; display: block !important;"
                             alt="icon">
                    '));
                }
            }
        });
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->colors([
                'primary' => Color::Cyan,
                'gray' => Color::Slate,
                'warning' => Color::Amber,
            ])
            ->font('Plus Jakarta Sans')
            // Dua percobaan brandLogo custom sebelumnya (badge gradasi, lalu wordmark
            // teks dipaksa warna lewat !important) tetap ditolak pemilik sistem — jadi
            // dilepas total. Ini pakai rendering bawaan Filament untuk brandName saja
            // (elemen .fi-logo standar), paling aman karena tidak baku hantam sama
            // stylesheet Filament sendiri.
            //
            // "Kediri" disertakan (bukan cuma "SMK Al-Amien") supaya sama persis
            // dengan nama yang dipakai situs publik (config/seotools.php) — brandName
            // ini juga jadi akhiran judul tab peramban lewat override di
            // resources/views/vendor/filament-panels/components/layout/base.blade.php.
            ->brandName('SMK Al-Amien Kediri')
            // Tab peramban admin sebelumnya pakai ikon dunia generik bawaan browser —
            // tidak ada favicon yang di-set sama sekali di panel ini.
            ->favicon(asset('images/favicon.ico'))
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Master Data')
                    ->icon('heroicon-o-circle-stack')
                    ->collapsed(true),

                NavigationGroup::make()
                    ->label('Manajemen SPMB')
                    ->icon('heroicon-o-academic-cap')
                    ->collapsed(true),

                NavigationGroup::make()
                    ->label('CMS Web Sekolah')
                    ->icon('heroicon-o-globe-alt')
                    ->collapsed(true),
            ])

            // ── Inject Font + Global Styles ───────────────────
            ->renderHook(
                'panels::head.end',
                fn (): string => <<<'HTML'
                <link rel="preconnect" href="https://fonts.googleapis.com">
                <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

                <style>
                    /* ── Apply font ke seluruh panel ── */
                    *, .fi-body, .fi-sidebar, .fi-topbar,
                    .fi-section, .fi-modal, .fi-form {
                        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif !important;
                    }

                    /* ── Global primary button: gradient teal ── */
                    .fi-btn-color-primary.fi-btn {
                        background: linear-gradient(
                            135deg,
                            rgb(var(--primary-500)) 0%,
                            rgb(var(--primary-700)) 100%
                        ) !important;
                        box-shadow: 0 2px 12px rgb(var(--primary-600) / 0.30) !important;
                        border-color: transparent !important;
                        transition: transform 0.2s ease, box-shadow 0.2s ease !important;
                    }
                    .fi-btn-color-primary.fi-btn:hover {
                        transform: translateY(-1px) !important;
                        box-shadow: 0 4px 20px rgb(var(--primary-600) / 0.45) !important;
                    }
                    .fi-btn-color-primary.fi-btn:active {
                        transform: translateY(0) !important;
                    }

                    /* ── Sidebar active item ── */
                    .fi-sidebar-item-active .fi-sidebar-item-label {
                        color: rgb(var(--primary-600)) !important;
                        font-weight: 600 !important;
                    }
                    .dark .fi-sidebar-item-active .fi-sidebar-item-label {
                        color: rgb(var(--primary-400)) !important;
                    }

                    /* ── Brand logo alignment ── */
                    .fi-sidebar-header {
                        display: flex;
                        align-items: center;
                        gap: 0.5rem;
                    }
                </style>
                HTML
            )

            // ── Resources, Pages, Widgets ─────────────────────
            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\\Filament\\Resources'
            )
            // App\Filament\Pages\Dashboard (bukan Filament\Pages\Dashboard bawaan)
            // ditemukan otomatis lewat discoverPages di bawah — dia cuma override
            // label "Dasbor" jadi "Dashboard", rute dan widget tetap warisan bawaan.
            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\\Filament\\Pages'
            )
            // Widget "Selamat Datang" (AccountWidget bawaan Filament) sengaja tidak
            // didaftarkan — cuma kartu sambutan kosong, tidak menampilkan data apa
            // pun, dan bikin dasbor terasa mengulur sebelum konten yang berguna.
            ->discoverWidgets(
                in: app_path('Filament/Widgets'),
                for: 'App\\Filament\\Widgets'
            )

            // ── Middleware ────────────────────────────────────
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
