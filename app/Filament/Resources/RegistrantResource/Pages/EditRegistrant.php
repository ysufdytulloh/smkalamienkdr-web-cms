<?php

namespace App\Filament\Resources\RegistrantResource\Pages;

use App\Filament\Resources\BaseEditRecord;
use App\Filament\Resources\RegistrantResource;
use App\Models\Registrant;
use Illuminate\Support\Arr;

class EditRegistrant extends BaseEditRecord
{
    protected static string $resource = RegistrantResource::class;

    /** Path berkas hasil unggah, dipindahkan ke relasi setelah record tersimpan. */
    protected array $berkas = [];

    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var Registrant $record */
        $record = $this->record;

        return RegistrantResource::isiBerkasKeForm($record, $data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->berkas = Arr::only($data, array_keys(RegistrantResource::DOC_TYPES));

        return RegistrantResource::pisahkanBerkas($data);
    }

    protected function afterSave(): void
    {
        /** @var Registrant $record */
        $record = $this->record;

        RegistrantResource::simpanBerkasDariForm($record, $this->berkas);
    }
}
