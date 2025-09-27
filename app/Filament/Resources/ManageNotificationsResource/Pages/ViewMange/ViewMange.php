<?php

namespace App\Filament\Resources\ManageNotificationsResource\Pages\ViewMange;

use App\Filament\Resources\CityResource;
use App\Filament\Resources\ManageNotificationsResource;
use App\Models\Customer;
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



class ViewMange extends ViewRecord
{
    protected static string $resource = ManageNotificationsResource::class;
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
//    protected function getHeaderActions(): array
//    {
////        return [
////            Actions\ActionGroup::make([
////                Actions\EditAction::make(),
//////                TextEntry::make('name')
//////                    ->label('اسم الولاية')
//////                    ->getStateUsing(fn ($record) => $record->getTranslation('name', app()->getLocale()))
////
////            ])
////        ];
//    }

    public function getInfolist(string $name): Infolist
    {
        return Infolist::make()
            ->record($this->record)
            ->schema([
                Section::make('Details')
                    ->schema([
                        TextEntry::make('title')->color('primary'),
//                            ->getStateUsing(fn ($record) => $record?->getTranslation('name', app()->getLocale())),
                        TextEntry::make('body')->color('primary'),
                   TextEntry::make('send_to')->color('primary'),
                  TextEntry::make('user_name')->color('primary')
                    ->label('اسم المستخدم')
                    ->color('primary')
                    ->visible(fn ($record) => $record->send_to !== 'All')
                      ->getStateUsing(fn ($record) => Customer::find($record->user_name)?->name ?? 'غير معروف'),


                    TextEntry::make('date')->color('primary'),
                        TextEntry::make('time')->color('primary'),
            ])
                    ->columns(2),



            ]);
    }



}

