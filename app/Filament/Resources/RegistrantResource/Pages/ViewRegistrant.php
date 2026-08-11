<?php

namespace App\Filament\Resources\RegistrantResource\Pages;

use App\Filament\Resources\RegistrantResource;
use App\Models\Registrant;
use Filament\Resources\Pages\ViewRecord;

class ViewRegistrant extends ViewRecord
{
    protected static string $resource = RegistrantResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var Registrant $record */
        $record = $this->record;

        return RegistrantResource::isiBerkasKeForm($record, $data);
    }
}
