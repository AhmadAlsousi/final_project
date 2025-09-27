<?php

namespace App\Filament\Resources\CityResource\Pages;

use App\Filament\Resources\CityResource;
use Filament\Actions;
use Filament\Forms\Components\View;
//use Filament\Infolists\Components\TextEntry;
//use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Resources\Pages\ViewRecord;
//use Filament\Resources\View;
//use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;



class ViewCities extends ViewRecord
{
    protected static string $resource = CityResource::class;
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getHeaderActions(): array
    {
        return [
            Actions\ActionGroup::make([
                Actions\EditAction::make(),
//                TextEntry::make('name')
//                    ->label('اسم الولاية')
//                    ->getStateUsing(fn ($record) => $record->getTranslation('name', app()->getLocale()))

            ])
        ];
    }

    public function getInfolist(string $name): Infolist
    {
        return Infolist::make()
            ->record($this->record)
            ->schema([
                Section::make('Details')
                    ->schema([
                        TextEntry::make('name')->color('primary')
                        ->getStateUsing(fn ($record) => $record?->getTranslation('name', app()->getLocale())),
                        TextEntry::make('state.name')->color('primary'),
                        TextEntry::make('status')->color('primary')

                    ])
                    ->columns(2),



            ]);
    }



}

