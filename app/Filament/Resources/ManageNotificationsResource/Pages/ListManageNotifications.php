<?php

namespace App\Filament\Resources\ManageNotificationsResource\Pages;

use App\Filament\Resources\ManageNotificationsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListManageNotifications extends ListRecords
{
    protected static string $resource = ManageNotificationsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
