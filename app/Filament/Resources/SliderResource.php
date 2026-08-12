<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SliderResource\Pages;
use App\Models\Slider;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SliderResource extends Resource
{
    protected static ?string $model = Slider::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'CMS Web Sekolah';

    protected static ?string $navigationLabel = 'Banner Utama';

    protected static ?string $modelLabel = 'Banner';

    protected static ?string $pluralModelLabel = 'Banner Utama';

    protected static ?int $navigationSort = 1;

    // Disembunyikan dari navigasi (2026-08-12) — belum ada loop di halaman publik
    // yang membaca model Slider ini, hero beranda masih gambar statis. Admin bisa
    // isi banner di sini tapi tidak akan pernah tampil ke pengunjung, jadi
    // membingungkan kalau tetap muncul di menu. Aktifkan lagi kalau hero beranda
    // sudah benar-benar dibikin jadi carousel yang membaca data ini.
    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->required()
                    ->maxSize(5120)
                    ->validationMessages([
                        'max' => 'Ukuran gambar terlalu besar, maksimal yang diizinkan adalah 5MB ya!',
                    ]),
                Forms\Components\TextInput::make('title')
                    ->maxLength(255),
                Forms\Components\TextInput::make('subtitle')
                    ->maxLength(255),
                Forms\Components\TextInput::make('cta_text')
                    ->maxLength(255),
                Forms\Components\TextInput::make('cta_link')
                    ->maxLength(255),
                Forms\Components\TextInput::make('order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('is_active')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('subtitle')
                    ->searchable(),
                Tables\Columns\TextColumn::make('cta_text')
                    ->searchable(),
                Tables\Columns\TextColumn::make('cta_link')
                    ->searchable(),
                Tables\Columns\TextColumn::make('is_active')
                    ->label('Status')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Aktif' : 'Tidak Aktif')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'danger'),
            ])
            // Sama seperti ProgramResource/PartnerResource — tidak ada EditAction
            // sama sekali sebelumnya, cuma Hapus. recordUrl bikin klik baris buka
            // halaman Ubah.
            ->recordUrl(fn (Slider $record) => static::getUrl('edit', ['record' => $record]))
            ->actions([
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->button()
                    ->color('danger')
                    ->icon('heroicon-m-trash')
                    ->requiresConfirmation(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSliders::route('/'),
            'create' => Pages\CreateSlider::route('/create'),
            'edit' => Pages\EditSlider::route('/{record}/edit'),
        ];
    }
}
