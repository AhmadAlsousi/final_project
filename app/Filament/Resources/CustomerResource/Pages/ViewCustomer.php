<?php

namespace App\Filament\Resources\CustomerResource\Pages;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Infolists\Infolist;
use App\Filament\Resources\CustomerResource;
use Filament\Resources\Pages\ViewRecord;


class ViewCustomer extends ViewRecord
{
    protected static string $resource = CustomerResource::class;

    public function getInfolist(string $name): Infolist
    {
        return Infolist::make()
            ->record($this->record)
            ->schema([
                Section::make('Details')
                    ->schema([
                        TextEntry::make('first_name')->color('primary'),
                        TextEntry::make('last_name')->color('primary'),
                        TextEntry::make('phone')->color('primary'),
                        TextEntry::make('status')
                            ->label('الحالة')
                            ->formatStateUsing(fn ($state) => __('enums.tag.' . $state->value))

                            ->color('primary'),
                        TextEntry::make('state.name') ->color('primary'),
                        TextEntry::make('city.name')->color('primary'),
                        TextEntry::make('created_at')->color('primary'),
                              SpatieMediaLibraryImageEntry::make('Image')
                                  ->collection(\App\Enum\Image\CustomerEnum::Image_Customer->value)

                                  ->height(150)
                                  ->width(150)
                                  ->extraAttributes([
                                      'class' => 'rounded-full object-cover',
                                  ]),
                    ])
                    ->columns(2),



            ]);
    }

}
