<?php

namespace App\Filament\Resources\GovernmentEntitiesResource\Pages;

use App\Enum\Image\EntitiesEnum;
use App\Enum\Image\ProviderEnum;
use App\Filament\Resources\GovernmentEntitiesResource;
use App\Filament\Resources\OfferResource;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;

use Filament\Actions;

use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewGovernmentEntities extends ViewRecord
{
    protected static string $resource = GovernmentEntitiesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
    public function getInfolist(string $name): Infolist
    {
        return Infolist::make()
            ->record($this->record)
            ->schema([
                TextEntry::make('name')
                    ->label('عنوان العرض')
                    ->getStateUsing(fn ($record) => $record->getTranslation('name', app()->getLocale())),

                TextEntry::make('phone'),
                ImageEntry::make('image')

                    ->getStateUsing(fn($record) => $record->getFirstMediaUrl(EntitiesEnum::Entities->value))
                    ->width(300)
                    ->height(300)
                    ->extraAttributes([
                        'class' => 'rounded-sm object-cover',
                    ]),
                TextEntry::make('facebook'),
                TextEntry::make('instagram'),
                TextEntry::make('status')
                    ->label('الحالة')
                    ->formatStateUsing(fn ($state) => __('enums.tag.' . $state->value))

                ,


            ]);
    }







}
