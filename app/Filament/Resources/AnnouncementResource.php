<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnnouncementResource\Pages;
use App\Models\Announcement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationGroup = 'Manajemen SPMB';

    protected static ?string $navigationLabel = 'Pengumuman SPMB';

    protected static ?string $modelLabel = 'Pengumuman';

    protected static ?string $pluralModelLabel = 'Pengumuman SPMB';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Konten Pengumuman')
                ->description('Tulis informasi atau hasil seleksi pendaftaran di sini.')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul Pengumuman')
                        ->placeholder('Contoh: JADWAL PELAKSANAAN TES GELOMBANG 1')
                        ->required()
                        ->maxLength(200)
                        ->columnSpanFull(),

                    Forms\Components\Select::make('type')
                        ->label('Tipe Pengumuman')
                        ->options(Announcement::typeOptions())
                        ->required()
                        ->placeholder('Pilih salah satu opsi')
                        ->columnSpan(1),

                    Forms\Components\Toggle::make('is_published')
                        ->label('Terbitkan?')
                        ->default(true)
                        ->columnSpan(1),

                    Forms\Components\RichEditor::make('content')
                        ->label('Isi Pengumuman')
                        ->placeholder('Tulis detail pengumuman di sini...')
                        ->required()
                        ->toolbarButtons([
                            'bold', 'italic', 'underline', 'strike',
                            'link', 'h2', 'h3', 'blockquote',
                            'bulletList', 'orderedList', 'undo', 'redo',
                        ])
                        ->columnSpanFull(),

                    Forms\Components\Toggle::make('is_pinned')
                        ->label('Sematkan di Atas?')
                        ->default(false)
                        ->columnSpan(1),

                    Forms\Components\DateTimePicker::make('published_at')
                        ->label('Tanggal Publikasi')
                        ->displayFormat('d/m/Y H:i')
                        ->columnSpan(1),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Pengumuman')
                    ->searchable()
                    ->limit(60)
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn ($state) => Announcement::typeOptions()[$state] ?? $state)
                    ->color(fn ($state) => match ($state) {
                        'hasil_seleksi' => 'success',
                        'jadwal' => 'info',
                        'pengumuman' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\IconColumn::make('is_published')
                    ->label('Terbit')
                    ->boolean()
                    ->alignCenter(),

                Tables\Columns\IconColumn::make('is_pinned')
                    ->label('Pin')
                    ->boolean()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('is_pinned', 'desc')
            ->actions([
                Tables\Actions\EditAction::make()
                    ->button()
                    ->color('gray'),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->button()
                    ->color('danger')
                    ->icon('heroicon-m-trash')
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAnnouncements::route('/'),
            'create' => Pages\CreateAnnouncement::route('/create'),
            'edit' => Pages\EditAnnouncement::route('/{record}/edit'),
        ];
    }
}
