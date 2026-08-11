<?php

namespace App\Filament\Resources;

use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class BaseEditRecord extends EditRecord
{
    protected function getFormActions(): array
    {
        $label = $this->getResource()::getModelLabel();

        return [
            $this->getSaveFormAction()->label('Simpan '.ucwords($label)),
            $this->getCancelFormAction()->label('Batal'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * Tombol kembali ke daftar, ditaruh di header (bukan cuma "Batal" di bawah
     * form) supaya konsisten di semua halaman Edit dan terlihat tanpa harus
     * scroll ke bawah dulu.
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('kembali')
                ->label('Kembali ke Daftar')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(fn () => $this->getResource()::getUrl('index')),
        ];
    }
}
