<?php

namespace App\Filament\Resources\RegistrantResource\Pages;

use App\Filament\Resources\BaseCreateRecord;
use App\Filament\Resources\RegistrantResource;
use App\Models\Registrant;
use Illuminate\Support\Arr;

class CreateRegistrant extends BaseCreateRecord
{
    protected static string $resource = RegistrantResource::class;

    /** Path berkas hasil unggah, ditahan sampai record punya id. */
    protected array $berkas = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->berkas = Arr::only($data, array_keys(RegistrantResource::DOC_TYPES));

        return RegistrantResource::pisahkanBerkas($data);
    }

    protected function afterCreate(): void
    {
        /** @var Registrant $record */
        $record = $this->record;

        RegistrantResource::simpanBerkasDariForm($record, $this->berkas);
    }
}
