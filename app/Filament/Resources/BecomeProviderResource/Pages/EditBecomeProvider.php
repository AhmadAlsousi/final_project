<?php

namespace App\Filament\Resources\BecomeProviderResource\Pages;

use App\Filament\Resources\BecomeProviderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBecomeProvider extends EditRecord
{
    protected static string $resource = BecomeProviderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
