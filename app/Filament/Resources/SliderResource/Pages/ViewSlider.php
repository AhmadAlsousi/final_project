<?php

namespace App\Filament\Resources\SliderResource\Pages;

use App\Enum\Image\ProviderEnum;
use App\Enum\Image\SliderEnum;
use App\Filament\Resources\CityResource;
use App\Filament\Resources\SliderResource;
use Filament\Actions;
use Filament\Forms\Components\View;
//use Filament\Infolists\Components\TextEntry;
//use Filament\Infolists\Infolist;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Resources\Pages\ViewRecord;
//use Filament\Resources\View;
//use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;



class ViewSlider extends ViewRecord
{
    protected static string $resource = SliderResource::class;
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
    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('معلومات السلايدر')
                    ->schema([
                        TextEntry::make('title')->color('primary'),
                        TextEntry::make('service_provider.name')->color('primary'),
                        ImageEntry::make('image')

                            ->getStateUsing(fn($record) => $record->getFirstMediaUrl(SliderEnum::Slider->value))
                            ->width(300)
                            ->height(300)
                            ->extraAttributes([
                                'class' => 'rounded-sm object-cover',
                            ])

                        ,
                        TextEntry::make('status')->color('primary'),
                        TextEntry::make('created_at')
                            ->label('تاريخ الإنشاء')
                            ->dateTime('d/m/Y - H:i')
                        ->color('primary'),
                    ])
                    ->columns(1), // أو 2 لو تحب توزيع الحقول على عمودين
            ]);
    }


}
