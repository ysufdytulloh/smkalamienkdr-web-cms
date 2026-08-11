<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProgramResource\Pages;
use App\Models\AcademicYear;
use App\Models\Program;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProgramResource extends Resource
{
    protected static ?string $model = Program::class;

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Jurusan';

    protected static ?string $modelLabel = 'Jurusan';

    protected static ?string $pluralModelLabel = 'Jurusan';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Informasi Jurusan')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Lengkap Jurusan')
                        ->placeholder('Contoh: TEKNIK KOMPUTER DAN JARINGAN')
                        ->required()
                        ->maxLength(100)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', Str::slug($state))
                        )
                        ->extraInputAttributes([
                            'style' => 'text-transform: uppercase',
                            'oninput' => 'this.value = this.value.toUpperCase()',
                        ])
                        ->dehydrateStateUsing(fn ($state) => strtoupper($state))
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('code')
                        ->label('Kode/Singkatan Jurusan')
                        ->placeholder('Contoh: TKJ')
                        ->required()
                        ->maxLength(10)
                        ->extraInputAttributes([
                            'style' => 'text-transform: uppercase',
                            'oninput' => 'this.value = this.value.toUpperCase()',
                        ])
                        ->dehydrateStateUsing(fn ($state) => strtoupper($state))
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('quota')
                        ->label('Kuota Penerimaan per Tahun')
                        ->helperText('Batas maksimal siswa yang diterima khusus untuk jurusan ini.')
                        ->required()
                        ->numeric()
                        ->default(36)
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('order')
                        ->label('Urutan Tampil')
                        ->helperText('Angka terkecil akan ditampilkan paling atas/pertama di website.')
                        ->required()
                        ->numeric()
                        ->default(0)
                        ->columnSpan(1),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Status Aktif?')
                        ->default(true)
                        ->columnSpanFull(),

                    Forms\Components\Hidden::make('slug'),
                ])
                ->columns(2),

            Forms\Components\Section::make('Konten Website')
                ->schema([
                    Forms\Components\FileUpload::make('cover_image')
                        ->label('Gambar/Cover Jurusan')
                        ->helperText('Upload foto kegiatan atau ikon ilustrasi jurusan (Format: JPG/PNG).')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('programs')
                        ->maxSize(2048)
                        ->columnSpanFull(),

                    Forms\Components\RichEditor::make('description')
                        ->label('Deskripsi Jurusan')
                        ->helperText('Jelaskan apa saja yang dipelajari di jurusan ini, prospek kerja, dan keunggulannya.')
                        ->toolbarButtons([
                            'bold', 'italic', 'underline', 'strike',
                            'link', 'h2', 'h3', 'blockquote',
                            'bulletList', 'orderedList', 'undo', 'redo',
                        ])
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('short_desc')
                        ->label('Deskripsi Singkat')
                        ->helperText('Tampil di kartu jurusan di halaman beranda (maks. 200 karakter).')
                        ->rows(3)
                        ->maxLength(200)
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('prospek_kerja')
                        ->label('Prospek Kerja')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')
                    ->label('Cover')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(asset('images/placeholder.png')),

                TextColumn::make('name')
                    ->label('Nama Jurusan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('code')
                    ->label('Kode')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('quota')
                    ->label('Kuota/Tahun')
                    ->alignCenter(),

                // Sebelumnya kuota cuma angka informasi, tidak pernah dibandingkan
                // ke jumlah yang benar-benar diterima — jadi tidak ada yang
                // ketahuan kalau kuota sebuah jurusan sudah lewat sampai dihitung
                // manual. Dihitung khusus tahun ajaran aktif, lihat
                // Program::acceptedCount().
                TextColumn::make('accepted_ratio')
                    ->label('Diterima Tahun Ini')
                    ->alignCenter()
                    ->badge()
                    ->state(function (Program $record) {
                        $diterima = $record->acceptedCount(AcademicYear::where('is_active', true)->value('id'));

                        return "{$diterima} / {$record->quota}";
                    })
                    ->color(function (Program $record) {
                        $diterima = $record->acceptedCount(AcademicYear::where('is_active', true)->value('id'));

                        return match (true) {
                            $diterima > $record->quota => 'danger',
                            $diterima === $record->quota => 'warning',
                            default => 'gray',
                        };
                    })
                    ->tooltip('Jumlah pendaftar berstatus Diterima pada tahun ajaran aktif, dibanding kuota jurusan.'),

                TextColumn::make('order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('is_active')
                    ->label('Status Jurusan')
                    ->alignCenter()
                    ->badge()
                    ->state(fn (Program $record): string => $record->is_active ? 'AKTIF' : 'TIDAK AKTIF')
                    ->color(fn (string $state): string => match ($state) {
                        'AKTIF' => 'success',
                        'TIDAK AKTIF' => 'gray',
                    }),
            ])
            ->defaultSort('order', 'asc')
            ->reorderable('order')
            // Sebelumnya tidak ada EditAction sama sekali di sini — satu-satunya
            // aksi baris cuma Hapus, tidak ada cara mengubah data jurusan dari
            // daftar ini kecuali lewat tinker. recordUrl bikin klik baris langsung
            // buka halaman Ubah.
            ->recordUrl(fn (Program $record) => static::getUrl('edit', ['record' => $record]))
            ->actions([
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->button()
                    ->color('danger')
                    ->icon('heroicon-m-trash')
                    ->requiresConfirmation(),
            ])
            ->bulkActions([

            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrograms::route('/'),
            'create' => Pages\CreateProgram::route('/create'),
            'edit' => Pages\EditProgram::route('/{record}/edit'),
        ];
    }
}
