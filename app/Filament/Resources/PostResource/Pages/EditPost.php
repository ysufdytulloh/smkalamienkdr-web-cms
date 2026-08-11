<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\BaseEditRecord;
use App\Filament\Resources\PostResource;
use Filament\Actions;

class EditPost extends BaseEditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...parent::getHeaderActions(),
            Actions\DeleteAction::make(),
        ];
    }
}
