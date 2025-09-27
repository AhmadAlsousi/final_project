<?php

namespace App\Filament\Resources\ServiceProviderResource\Pages;

use App\Enum\Image\ProviderEnum;
use App\Filament\Resources\ServiceProviderResource;

use App\Models\ServiceProvider;
use Filament\Actions;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewServiceProvider extends ViewRecord
{
    protected static string $resource = ServiceProviderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    public function mount(ServiceProvider|string|int $record): void
    {
        parent::mount($record);

        $this->record->record();
    }

    public function getInfolist(string $name): Infolist
    {
        return Infolist::make()
            ->record($this->record)
            ->schema([
                Section::make('Details')
                    ->schema([
                        TextEntry::make('name')->color('primary'),
                        TextEntry::make('shop_name')->color('primary'),
                        TextEntry::make('category.name')->color('primary'),
                        TextEntry::make('subcategory.name')->color('primary'),
                        TextEntry::make('description')->color('primary'),
                        TextEntry::make('state.name')->color('primary'),
                        TextEntry::make('city.name')->color('primary'),
                        TextEntry::make('phone')->color('primary'),
                        TextEntry::make('whatsapp')->color('primary'),
                        TextEntry::make('facebook')->color('primary'),
                        TextEntry::make('instagram')->color('primary'),
                        TextEntry::make('tags.name')->color('primary'),

                        ImageEntry::make('image')

                            ->getStateUsing(fn($record) => $record->getFirstMediaUrl(ProviderEnum::Service_PROVIDER->value))
                            ->width(300)
                            ->height(300)
                            ->extraAttributes([
                                'class' => 'rounded-sm object-cover',
                            ])

                        ,
                        ImageEntry::make('gallery')

                            ->getStateUsing(fn($record) => $record->getFirstMediaUrl(ProviderEnum::Gallery_Provider->value))
                            ->width(300)
                            ->height(300)
                            ->extraAttributes([
                                'class' => 'rounded-sm object-cover',
                            ])

                        ,
                        TextEntry::make('number_of_views')->color('primary'),
                        TextEntry::make('status')->color('primary'),

                        TextEntry::make('start_date')->color('primary'),
                        TextEntry::make('end_date')->color('primary'),


                        //                            ->getStateUsing(fn ($record) => $record?->getTranslation('name', app()->getLocale())),
//                        TextEntry::make('state.name')->color('primary'),

                    ])
                    ->columns(2),


            ]);
    }


}
