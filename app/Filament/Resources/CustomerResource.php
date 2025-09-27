<?php

namespace App\Filament\Resources;

use App\Enum\Permission\StatusEnum;
use App\Enum\Status\CustomerEnum;
use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers;
use App\Models\City;
use App\Models\Customer;
use App\Models\State;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Validation\Rules\Password;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('first_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('last_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->rule('digits:10')
                    ->required()
                    ,
                Forms\Components\TextInput::make('password')
                   ->rule( ['password' => ['required', 'confirmed', 'min:8'
                    ,Password::min(8)->mixedCase()->symbols()->numbers()]])
                    ->password()
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('state_id')
                    ->required()->relationship('state', 'name')
                    ->reactive()  ,
                SpatieMediaLibraryFileUpload::make('Image')
                    ->collection(\App\Enum\Image\CustomerEnum::Image_Customer->value),
                Forms\Components\Select::make('city_id')
                    ->required()
                    ->options(function (callable $get) {
                        $stateId = $get('state_id');
                        return City::where('state_id', $stateId)
                            ->pluck('name', 'id')

                            ->toArray();
                    }),

                Forms\Components\Select::make('status')
                    ->required()
                    ->options(
                        collect(\App\Enum\Status\CustomerEnum::cases())
                            ->mapWithKeys(fn ($case) => [
                                $case->value => __('enums.tag.' . $case->value)
                            ])
                            ->toArray())->default(CustomerEnum::Active->value)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('first_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('last_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->formatStateUsing(fn ($state) => Carbon::parse($state)
                        ->timezone(config('app.timezone'))
                        ->format('Y-m-d H:i'))



                    ->sortable()
                   ,
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->timezone(config('app.timezone'))
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->formatStateUsing(fn ($state) => __('enums.tag.' . $state->value))

                ,
            ])
            ->filters([
//                status:
                Tables\Filters\SelectFilter::make('status')
                    ->options(
                        collect(\App\Enum\Status\CustomerEnum::cases())
                            ->mapWithKeys(fn ($case) => [
                                $case->value => __('enums.tag.' . $case->value)
                            ])
                            ->toArray()),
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

            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
            'view' => Pages\ViewCustomer::route('/{record}'),
        ];
    }
}
