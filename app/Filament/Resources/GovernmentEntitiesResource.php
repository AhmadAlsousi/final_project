<?php

namespace App\Filament\Resources;

use App\Enum\Image\EntitiesEnum;
use App\Enum\Image\OfferEnum;
use App\Enum\Status\SliderEnum;
use App\Filament\Resources\GovernmentEntitiesResource\Pages;
use App\Filament\Resources\GovernmentEntitiesResource\RelationManagers;
use App\Models\GovernmentEntity;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GovernmentEntitiesResource extends Resource
{
    protected static ?string $model = GovernmentEntity::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                SpatieMediaLibraryFileUpload::make('Image')
                    ->collection(EntitiesEnum::Entities->value)
                    ->required()
//                    ->getStateUsing(fn ($record) => $record->getFirstMediaUrl(OfferEnum::Offers_Image->value) ?: asset('images/default.jpg'))
                ,

                Forms\Components\TagsInput::make('phone')
                    ->label('أرقام الهاتف')
                    ->placeholder('أدخل رقم واضغط Enter')
                    ->separator(',')
                    ->required()


                ,



                Forms\Components\TextInput::make('Facebook')
                    ->maxLength(255),
                Forms\Components\TextInput::make('Instagram')
                    ->maxLength(255),
                Forms\Components\Select::make('status')
                    ->required()
                    ->options(
                        collect(\App\Enum\Status\EntitiesEnum::cases())
                            ->mapWithKeys(fn ($case) => [
                                $case->value => __('enums.tag.' . $case->value)
                            ])
                            ->toArray())->default(\App\Enum\Status\EntitiesEnum::Active->value),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->getStateUsing(fn ($record) => $record->getTranslation('name', app()->getLocale())),

                Tables\Columns\TextColumn::make('phone'),

                Tables\Columns\SpatieMediaLibraryImageColumn::make('Image')
                    ->collection(EntitiesEnum::Entities->value)
                    ->circular(),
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
                Tables\Filters\SelectFilter::make('status')
                    ->options(
                        collect(\App\Enum\Status\EntitiesEnum::cases())
                            ->mapWithKeys(fn ($case) => [
                                $case->value => __('enums.tag.' . $case->value)
                            ])
                            ->toArray()),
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
            'index' => Pages\ListGovernmentEntities::route('/'),
            'create' => Pages\CreateGovernmentEntities::route('/create'),
            'edit' => Pages\EditGovernmentEntities::route('/{record}/edit'),
            'view'=>Pages\ViewGovernmentEntities::route('/{record}'),
        ];
    }
}
