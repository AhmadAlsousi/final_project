<?php

namespace App\Filament\Resources\GovernmentEntitiesResource\Pages;

use App\Filament\Resources\GovernmentEntitiesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGovernmentEntities extends EditRecord
{
    protected static string $resource = GovernmentEntitiesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
