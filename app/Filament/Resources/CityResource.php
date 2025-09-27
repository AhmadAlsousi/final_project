<?php

namespace App\Filament\Resources;

use App\Enum\Permission\StatusEnum;
use App\Enum\Status\CityEnum;
use App\Enum\Status\StateEnum;
use App\Filament\Resources\CityResource\Pages;
use App\Filament\Resources\CityResource\RelationManagers;
use App\Models\City;
use App\Models\State;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Filters\SelectFilter;
use function Pest\Laravel\get;


class CityResource extends Resource
{
    protected static ?string $model = City::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
//                Forms\Components\TextInput::make('name')
//                    ->required()
//                    ->maxLength(255),
                TextInput::make('name.ar')
                    ->label('الاسم بالعربية')
                    ->required(),

                TextInput::make('name.en')
                    ->label('الاسم بالإنجليزية')
                    ->required(),

                Forms\Components\Select::make('state_id')
                    ->options(function () {
                        $states = State::where('status', StateEnum::Active->value)->get();
//                        dd($states);
//                        if ($states->isEmpty()) {
//                            throw new \Exception('No active states found');
//                        }

                        return $states->mapWithKeys(function ($state) {
                            return [
                                $state->id => $state->getTranslation('name', app()->getLocale())
                            ];
                        })->toArray();
                    })



                    ->required()
//                Forms\Components\Select::make('state_id')
//                    ->options(function () {
//                        return State::where('status', StateEnum::Active->value)
//                            ->get()
//                            ->mapWithKeys(function ($state) {
//                                return [$state->id => $state->translated_name];
//                            });
//                    })
//                    ->required()
                   ,

                Forms\Components\Select::make('status')
                    ->required()
                    ->options(
                        collect(\App\Enum\Status\CityEnum::cases())
                            ->mapWithKeys(fn ($case) => [
                                $case->value => __('enums.tag.' . $case->value)
                            ])
                            ->toArray())->default(StateEnum::Active->value)




            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('state.name')

                    ->sortable(),
                TextColumn::make('status')
                    ->formatStateUsing(fn ($state) => __('enums.tag.' . $state->value))

                ,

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
                Tables\Filters\Filter::make('Active')
                ->query(fn(Builder $query)=>$query->where('status', StatusEnum::ACTIVE->value)),
                Tables\Filters\Filter::make('InActive')
                    ->query(fn(Builder $query)=>$query->where('status', StatusEnum::INACTIVE->value))
            , Tables\Filters\SelectFilter::make('state_id')
                    ->label('State')

                    ->options(State::all()->pluck('name', 'id')->toArray())
                    ->searchable(),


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
            'index' => Pages\ListCities::route('/'),
            'create' => Pages\CreateCity::route('/create'),
            'edit' => Pages\EditCity::route('/{record}/edit'),
            'view'=>Pages\ViewCities::route('/{record}'),
        ];
    }
}
