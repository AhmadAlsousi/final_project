<?php

namespace App\Filament\Resources;

use App\Enum\Status\Tag\TagEnum;
use App\Filament\Resources\TagResource\Pages;
use App\Filament\Resources\TagResource\RelationManagers;
use App\Models\Tag;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\App;

class TagResource extends Resource
{
    protected static ?string $model = Tag::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('status')
                    ->options(
                        collect(['active', 'inactive'])
                            ->mapWithKeys(fn ($value) => [
                                $value => __('enums.tag.' . $value)
                            ])
                            ->toArray()
                    )
                    ->required()

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('Total Number of service providers that use this tag')
                    ->getStateUsing(
                        function ($record) {
                            $countprovider = Tag::where('id', $record->id)->first();
                            if ($countprovider) {
                                $count = $countprovider->serviceProviders()->count();
                                $countprovider->Total_Number_of_service_providers_that_use_this_tag=$count;
                                $countprovider->save();
                                return $count;
                            } else {
                                return 0;
                            }


                        }
                    ),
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
                Tables\Filters\Filter::make('Active')
                    ->query(fn(Builder $query): Builder => $query->where('status', TagEnum::Active->value)),
                Tables\Filters\Filter::make('InActive')
                    ->query(fn(Builder $query): Builder => $query->where('status', TagEnum::Inactive->value)),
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

            ])->recordUrl(function ($record) {
                return static::getUrl('view', ['record' => $record]);
            });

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
            'index' => Pages\ListTags::route('/'),
            'create' => Pages\CreateTag::route('/create'),
            'edit' => Pages\EditTag::route('/{record}/edit'),
            'view' => Pages\ViewTag::route('/{record}'),

        ];
    }
}
