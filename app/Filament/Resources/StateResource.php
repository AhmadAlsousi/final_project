<?php

namespace App\Filament\Resources;

use App\Enum\Permission\StatusEnum;
use App\Enum\Status\StateEnum;
use App\Filament\Resources\StateResource\Pages;
use App\Filament\Resources\StateResource\RelationManagers;
use App\Filament\Resources\StateResource\RelationManagers\CitesRelationManager;
use App\Models\City;
use App\Models\State;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StateResource extends Resource
{
    protected static ?string $model = State::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('status')
                    ->required()
                    ->options(
                        collect(\App\Enum\Status\StateEnum::cases())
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
                Tables\Columns\TextColumn::make('Total Number of cities')
                   ->getStateUsing(
                        function ($record){
                            $state= State::where('id',$record->id)->first();
                            return $state?$state->cites()->count():0;

                        }
                    ),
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
                    ->query(fn(Builder $query): Builder => $query->where('status',StatusEnum::ACTIVE)),
                 Tables\Filters\Filter::make('InActive')
                     ->query(fn(Builder $query): Builder => $query->where('status',StatusEnum::INACTIVE))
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
            ])->recordUrl(function ($record){
                return static::getUrl('view',['record'=>$record]);
            }) ;
    }

    public static function getRelations(): array
    {
        return [
            CitesRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStates::route('/'),
            'create' => Pages\CreateState::route('/create'),
            'edit' => Pages\EditState::route('/{record}/edit'),
            'view' => Pages\ViewState::route('/{record}/view'),

        ];
    }
}
