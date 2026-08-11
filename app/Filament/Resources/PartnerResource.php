<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnerResource\Pages;
use App\Models\Partner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PartnerResource extends Resource
{
    protected static ?string $model = Partner::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationGroup = 'CMS Web Sekolah';

    protected static ?string $navigationLabel = 'Mitra Industri';

    protected static ?string $modelLabel = 'Mitra';

    protected static ?string $pluralModelLabel = 'Mitra Industri';

    protected static ?int $navigationSort = 13;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Mitra')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Mitra/Perusahaan')
                        ->required()
                        ->maxLength(100)
                        ->columnSpanFull(),

                    Forms\Components\FileUpload::make('logo')
                        ->label('Logo Mitra')
                        ->image()
                        ->disk('public')
                        ->directory('partners')
                        ->maxSize(2048)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('website')
                        ->label('Website')
                        ->url()
                        ->placeholder('https://...')
                        ->maxLength(200)
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('order')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(0)
                        ->columnSpan(1),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Tampil di Website?')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->width(80)->height(40),
                TextColumn::make('name')
                    ->label('Nama Mitra')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('website')
                    ->label('Website')
                    ->url(fn ($record) => $record->website)
                    ->placeholder('—'),
                TextColumn::make('is_active')
                    ->label('Status Aktif')
                    ->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Tidak Aktif')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'danger'),
            ])
            ->defaultSort('order', 'asc')
            ->reorderable('order')
            // Sama seperti ProgramResource — tidak ada EditAction sama sekali
            // sebelumnya, cuma Hapus. recordUrl bikin klik baris buka halaman Ubah.
            ->recordUrl(fn (Partner $record) => static::getUrl('edit', ['record' => $record]))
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPartners::route('/'),
            'create' => Pages\CreatePartner::route('/create'),
            'edit' => Pages\EditPartner::route('/{record}/edit'),
        ];
    }
}
