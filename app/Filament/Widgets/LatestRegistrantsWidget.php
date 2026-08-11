<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\RegistrantResource;
use App\Models\Registrant;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

/**
 * Lihat catatan di RegistrantsStatusChart — widget ini isi sisa ruang kosong
 * dasbor dengan pendaftar yang baru masuk, plus tautan langsung ke halaman
 * verifikasinya (lihat ViewRegistrant::getHeaderActions()).
 */
class LatestRegistrantsWidget extends BaseWidget
{
    protected static ?string $heading = 'Pendaftar Terbaru';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(Registrant::query()->latest('submitted_at')->limit(8))
            ->columns([
                Tables\Columns\TextColumn::make('registration_code')
                    ->label('Kode')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama Siswa')
                    ->searchable(),
                Tables\Columns\TextColumn::make('program.code')
                    ->label('Jurusan')
                    ->badge()
                    ->color('primary'),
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
            // Baris bisa diklik langsung, bukan cuma lewat tombol "Lihat" di ujung —
            // sama seperti perbaikan di RegistrantResource::table().
            ->recordUrl(fn (Registrant $record) => RegistrantResource::getUrl('view', ['record' => $record]))
            ->actions([
                Tables\Actions\Action::make('lihat')
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Registrant $record) => RegistrantResource::getUrl('view', ['record' => $record])),
            ])
            ->paginated(false)
            ->emptyStateHeading('Belum ada pendaftar')
            ->emptyStateIcon('heroicon-o-users');
    }
}
