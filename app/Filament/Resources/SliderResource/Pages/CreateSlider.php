<?php

namespace App\Filament\Resources\SliderResource\Pages;

use App\Filament\Resources\SliderResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSlider extends CreateRecord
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

    protected static string $resource = SliderResource::class;
}
