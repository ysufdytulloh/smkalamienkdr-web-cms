<?php

namespace App\Filament\Resources;

use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class BaseViewRecord extends ViewRecord
{
    /**
     * Sama seperti BaseEditRecord: tombol kembali ke daftar di header, bukan
     * cuma lewat breadcrumb, supaya konsisten dan langsung terlihat.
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
