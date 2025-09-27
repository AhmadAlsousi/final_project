<?php

namespace App\Filament\Resources\OfferResource\Pages;

use App\Enum\Image\ProviderEnum;
use App\Filament\Resources\OfferResource;
use App\Filament\Resources\ServiceProviderResource;

use App\Models\ServiceProvider;
use Filament\Actions;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewOffer extends ViewRecord
{
    protected static string $resource = OfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }






}
