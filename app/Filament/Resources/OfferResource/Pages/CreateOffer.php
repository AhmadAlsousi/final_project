<?php

namespace App\Filament\Resources\OfferResource\Pages;

use App\Filament\Resources\OfferResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateOffer extends CreateRecord
{
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (auth('serviceProvider')->check()) {
            $data['service_provider_id'] = auth('serviceProvider')->id();
        }

        return $data;
    }

    protected static string $resource = OfferResource::class;
}
