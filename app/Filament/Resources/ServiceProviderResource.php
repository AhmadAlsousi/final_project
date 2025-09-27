<?php

namespace App\Filament\Resources;

use App\Enum\Image\ProviderEnum;
use App\Enum\Status\ServiceProviderEnum;
use App\Enum\Status\StateEnum;
use App\Enum\Status\Tag\TagEnum;
use App\Filament\Resources\OfferResource\RelationManagers\OffersRelationManager;
use App\Filament\Resources\ServiceProviderResource\Pages;
use App\Filament\Resources\ServiceProviderResource\RelationManagers;
use App\Models\Category;
use App\Models\City;
use App\Models\ServiceProvider;
use App\Models\State;
use App\Models\Subcategory;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\App;

class ServiceProviderResource extends Resource
{
    protected static ?string $model = ServiceProvider::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('password')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('shop_name')
                    ->required()
                    ->maxLength(255),


                Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name',
                        function (Builder $query) {
                            return $query->where('status', \App\Enum\Status\CategoryEnum::Active->value);
                        }
                    )
                    ->reactive()
                    ->required(),

                Forms\Components\Select::make('subcategory_id')
                    ->label('Subcategory')
                    ->options(function (callable $get) {
                        $categoryId = $get('category_id');
                        return Subcategory::where('category_id', $categoryId)
                            ->pluck('name', 'id')
                            ->toArray();
                    })
                    ->required(),

                Forms\Components\TextInput::make('description')
                    ->required(),
                Forms\Components\Select::make('tags')
                    ->relationship('tags', 'name',
                        function (Builder $query) {


                                return $query->where('status', TagEnum::Active->value);




                            })
                    ->multiple()
                    ->preload()
                    ->required(),


                Forms\Components\Select::make('state_id')
                    ->required()
                    ->relationship('state', 'name'
                        , function (Builder $query) {
                            $query->where('status', StateEnum::Active->value);
                            return $query;
                        })
                    ->reactive(),
                Forms\Components\Select::make('city_id')->relationship('city', 'name')
                    ->required()
                    ->options(function (callable $get) {
                        $stateId = $get('state_id');
                        return City::where('state_id', $stateId)->where('status', \App\Enum\Status\CityEnum::Active->value)
                            ->pluck('name', 'id')
                            ->toArray();
                    }),
                Forms\Components\TextInput::make('phone')
                    ->required()->unique('service_providers', 'phone')->maxLength(10),
                Forms\Components\TextInput::make('whatsapp')
                    ->maxLength(10),

                Forms\Components\TextInput::make('facebook')
                    ->url()
                    ->maxLength(255)
                ,
                Forms\Components\TextInput::make('instagram')
                    ->url()
                    ->maxLength(255),
                Forms\Components\Select::make('status')
                    ->required()
                    ->options(
                        collect(ServiceProviderEnum::cases())
                            ->mapWithKeys(fn ($case) => [
                                $case->value => __('enums.tag.' . $case->value)
                            ])
                            ->toArray()
                    )
,
                Forms\Components\DatePicker::make('start_date')
                    ->required()
                    ->default(now()) // يعين التاريخ الحالي كقيمة افتراضية
                    ->required()
                    ->maxDate(now())
                ,// اختياري: يعرض تقويم مخصص

                Forms\Components\DatePicker::make('end_date')
                    ->required()
                    ->default(Carbon::now()->addDay()->startOfDay())
                    ->minDate(Carbon::now()->addDay()->startOfDay())


                ,
                SpatieMediaLibraryFileUpload::make('Image')
                    ->collection(ProviderEnum::Service_PROVIDER->value)
                ,
                SpatieMediaLibraryFileUpload::make('Gallery')
                    ->collection(ProviderEnum::Gallery_Provider->value)->multiple()
                ,

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('shop_name')
                    ->searchable(),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('Image')
                    ->collection(ProviderEnum::Service_PROVIDER->value),

                Tables\Columns\TextColumn::make('number_of_views')->sortable()
                    ->getStateUsing(
                        function ($record) {
                            $provider = ServiceProvider::where('id', $record->id)->first();
                            if ($provider) {
                                $provider->number_of_views = $provider->views()->count();
                                $provider->save();
                                return $provider->number_of_views;
                            } else {
                                return 0;
                            }
                        }

                    ),

                Tables\Columns\TextColumn::make('tags.name')
                    ->sortable(),


                TextColumn::make('status')
                    ->formatStateUsing(fn ($state) => __('enums.tag.' . $state->value)),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                ///Status:
                Tables\Filters\SelectFilter::make('status')
                    ->options(function () {
                        $status = ServiceProviderEnum::cases();
                        foreach ($status as $st) {
                            $sts[$st->value] = $st->name;
                        }
                        return $sts;
                    }),
                ///Category::
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Category Name')
                    ->options(function () {
                        $category = Category::where('status', \App\Enum\Status\CategoryEnum::Active->value)->pluck('name', 'id')->toArray();
                        return $category;
                    }),
                //Subcategory::
                Tables\Filters\SelectFilter::make('subcategory_id')
                    ->label('Subcategory Name')
                    ->options(function () {
                        $category = Subcategory::where('status', \App\Enum\Status\SubcategoryEnum::Active->value)->pluck('name', 'id')->toArray();
                        return $category;
                    }),
                //State::

                Tables\Filters\SelectFilter::make('state_id')
                    ->label('State')
                    ->options(function () {
                        $state = State::where('status', \App\Enum\Status\StateEnum::Active->value)->pluck('name', 'id')->toArray();
                        return $state;
                    }),
                //City::
                Tables\Filters\SelectFilter::make('city_id')
                    ->label('City')
                    ->options(function () {
                        return City::where('status', \App\Enum\Status\CityEnum::Active->value)
                            ->pluck('name', 'id')
                            ->toArray();
                    })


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
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            OffersRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServiceProviders::route('/'),
            'create' => Pages\CreateServiceProvider::route('/create'),
            'edit' => Pages\EditServiceProvider::route('/{record}/edit'),
            'view' => Pages\ViewServiceProvider::route('/{record}/view'),
        ];
    }
}
