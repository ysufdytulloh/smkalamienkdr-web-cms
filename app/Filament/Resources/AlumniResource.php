<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AlumniResource\Pages;
use App\Models\Alumni;
use App\Models\Program;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AlumniResource extends Resource
{
    protected static ?string $model = Alumni::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'CMS Web Sekolah';

    protected static ?string $navigationLabel = 'Alumni';

    protected static ?string $modelLabel = 'Alumni';

    protected static ?string $pluralModelLabel = 'Alumni';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Alumni')
                ->schema([
                    Forms\Components\FileUpload::make('photo')
                        ->label('Foto')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('alumni')
                        ->maxSize(2048)
                        ->columnSpan(1),

                    Forms\Components\Grid::make(1)
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama Lengkap')
                                ->required()
                                ->maxLength(100),
                            Forms\Components\TextInput::make('graduation_year')
                                ->label('Tahun Lulus')
                                ->required()
                                ->numeric()
                                ->maxLength(4),
                            Forms\Components\Select::make('program_id')
                                ->label('Jurusan')
                                ->options(fn () => Program::where('is_active', true)->pluck('name', 'id'))
                                ->placeholder('Pilih jurusan'),
                        ])
                        ->columnSpan(1),
                ])
                ->columns(2),

            Forms\Components\Section::make('Info Setelah Lulus')
                ->schema([
                    Forms\Components\TextInput::make('current_job')
                        ->label('Pekerjaan Saat Ini')
                        ->maxLength(100)
                        ->columnSpan(1),
                    Forms\Components\TextInput::make('company')
                        ->label('Perusahaan/Instansi')
                        ->maxLength(100)
                        ->columnSpan(1),
                    Forms\Components\Textarea::make('testimonial')
                        ->label('Testimoni')
                        ->rows(4)
                        ->columnSpanFull(),
                    Forms\Components\Toggle::make('is_featured')
                        ->label('Tampil sebagai Alumni Unggulan?')
                        ->default(false)
                        ->columnSpan(1),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Aktif?')
                        ->default(true)
                        ->columnSpan(1),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('graduation_year')
                    ->label('Lulus')
                    ->sortable()
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('program.code')
                    ->label('Jurusan')
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('current_job')
                    ->label('Pekerjaan')
                    ->placeholder('—'),
                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Unggulan')
                    ->boolean()
                    ->alignCenter(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->alignCenter(),
            ])
            ->defaultSort('graduation_year', 'desc')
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
            'index' => Pages\ListAlumni::route('/'),
            'create' => Pages\CreateAlumni::route('/create'),
            'edit' => Pages\EditAlumni::route('/{record}/edit'),
        ];
    }
}
