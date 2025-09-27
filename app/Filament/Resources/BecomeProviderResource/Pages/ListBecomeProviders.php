<?php

namespace App\Filament\Resources\BecomeProviderResource\Pages;

use App\Filament\Resources\BecomeProviderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBecomeProviders extends ListRecords
{
    protected static string $resource = BecomeProviderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
