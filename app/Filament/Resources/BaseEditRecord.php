<?php

namespace App\Filament\Resources;

use Filament\Resources\Pages\EditRecord;

class BaseEditRecord extends EditRecord
{
    protected function getFormActions(): array
    {
        $label = $this->getResource()::getModelLabel();

        return [
            $this->getSaveFormAction()->label('Simpan ' . ucwords($label)),
            $this->getCancelFormAction()->label('Batal'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
