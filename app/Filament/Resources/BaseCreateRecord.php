<?php

namespace App\Filament\Resources;

use Filament\Resources\Pages\CreateRecord;

class BaseCreateRecord extends CreateRecord
{
    protected function getFormActions(): array
    {
        $label = $this->getResource()::getModelLabel();

        return [
            $this->getCreateFormAction()->label('Buat ' . ucwords($label)),
            $this->getCancelFormAction()->label('Batal'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
