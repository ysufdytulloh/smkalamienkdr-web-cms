<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AchievementResource\Pages;
use App\Models\Achievement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AchievementResource extends Resource
{
    protected static ?string $model = Achievement::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationGroup = 'CMS Web Sekolah';

    protected static ?string $navigationLabel = 'Prestasi';

    protected static ?string $modelLabel = 'Prestasi';

    protected static ?string $pluralModelLabel = 'Prestasi';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Prestasi')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul Prestasi')
                        ->required()
                        ->maxLength(200)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('student_name')
                        ->label('Nama Siswa/Tim')
                        ->maxLength(100)
                        ->columnSpan(1),

                    Forms\Components\Select::make('level')
                        ->label('Tingkat')
                        ->options([
                            'sekolah' => 'Sekolah',
                            'kabupaten' => 'Kabupaten/Kota',
                            'provinsi' => 'Provinsi',
                            'nasional' => 'Nasional',
                            'internasional' => 'Internasional',
                        ])
                        ->required()
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('year')
                        ->label('Tahun')
                        ->numeric()
                        ->required()
                        ->minValue(2000)
                        ->maxValue(date('Y') + 1)
                        ->columnSpan(1),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Tampil di Website?')
                        ->default(true)
                        ->columnSpan(1),

                    Forms\Components\Textarea::make('description')
                        ->label('Keterangan')
                        ->rows(3)
                        ->columnSpanFull(),

                    Forms\Components\FileUpload::make('image')
                        ->label('Foto Piala/Sertifikat')
                        ->image()
                        ->disk('public')
                        ->directory('achievements')
                        ->maxSize(2048)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public'),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->limit(50)
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('student_name')
                    ->label('Siswa')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('level')
                    ->label('Tingkat')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'nasional' => 'warning',
                        'internasional' => 'success',
                        'provinsi' => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('year')
                    ->label('Tahun')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->alignCenter(),
            ])
            ->defaultSort('year', 'desc')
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
            'index' => Pages\ListAchievements::route('/'),
            'create' => Pages\CreateAchievement::route('/create'),
            'edit' => Pages\EditAchievement::route('/{record}/edit'),
        ];
    }
}
