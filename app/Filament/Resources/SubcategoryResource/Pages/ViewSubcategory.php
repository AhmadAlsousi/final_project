<?php

namespace App\Filament\Resources\SubcategoryResource\Pages;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\SubcategoryResource;

class ViewSubcategory extends ViewRecord
{
    protected static string $resource = SubcategoryResource::class;

    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}






