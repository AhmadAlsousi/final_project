<?php

namespace App\Filament\Resources;

use App\Enum\Image\CategoryEnum;
use App\Enum\Status\SliderEnum;
use App\Filament\Resources\SliderResource\Pages;
use App\Filament\Resources\SliderResource\RelationManagers;
use App\Models\ServiceProvider;
use App\Models\Slider;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SliderResource extends Resource
{
    protected static ?string $model = Slider::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),



                Forms\Components\Select::make('service_provider_id')

                    ->relationship('service_provider', 'name')
            ->default(fn () => auth('serviceProvider')->check() ? auth('serviceProvider')->id() : null)
            ->disabled(fn () => auth('serviceProvider')->check()),
                SpatieMediaLibraryFileUpload::make('Image')
                    ->collection(\App\Enum\Image\SliderEnum::Slider->value)
                    ->required(),

                Forms\Components\Select::make('status')
                    ->required()
                    ->options(
                        collect(\App\Enum\Status\SliderEnum::cases())
                            ->mapWithKeys(fn ($case) => [
                                $case->value => __('enums.tag.' . $case->value)
                            ])
                            ->toArray())->default(SliderEnum::ACTIVE->value)
]);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),

                Tables\Columns\TextColumn::make('service_provider.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('Image')
                    ->collection(\App\Enum\Image\SliderEnum::Slider->value)
                    ->circular(),



                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')
                    ->formatStateUsing(fn ($state) => __('enums.tag.' . $state))

                ,
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('service_provider_id')
                    ->label('Service Provider')
                    ->options(function () {
                        $state = ServiceProvider::where('status', \App\Enum\Status\ServiceProviderEnum::Active->value)->pluck('name', 'id')->toArray();
                        return $state;
                    }),
                Tables\Filters\SelectFilter::make('status')
                    ->options(
                        collect(\App\Enum\Status\SliderEnum::cases())
                            ->mapWithKeys(fn ($case) => [
                                $case->value => __('enums.tag.' . $case->value)
                            ])
                            ->toArray())
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\ViewAction::make(),])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ])

            ])->recordUrl(function ($record){
                return static::getUrl('view',['record'=>$record]);
            }) ;
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSliders::route('/'),
            'create' => Pages\CreateSlider::route('/create'),
            'edit' => Pages\EditSlider::route('/{record}/edit'),
            'view'=>Pages\ViewSlider::route('/{record}'),
        ];
    }
    public static function getEloquentQuery(): Builder
    {
        if (auth('serviceProvider')->check()) {
            return parent::getEloquentQuery()
                ->where('service_provider_id', auth('serviceProvider')->id());
        }
        return parent::getEloquentQuery();

    }

}
