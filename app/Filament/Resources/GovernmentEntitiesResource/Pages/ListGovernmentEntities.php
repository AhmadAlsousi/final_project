<?php

namespace App\Filament\Resources\GovernmentEntitiesResource\Pages;

use App\Filament\Resources\GovernmentEntitiesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGovernmentEntities extends ListRecords
{
    protected static string $resource = GovernmentEntitiesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
