<?php

namespace App\Filament\Resources;

use App\Enum\Status\CategoryEnum;
use App\Enum\Status\SubcategoryEnum;
use App\Filament\Resources\SubcategoryResource\Pages;
use App\Filament\Resources\SubcategoryResource\RelationManagers;
use App\Models\Category;
use App\Models\Subcategory;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SubcategoryResource extends Resource
{
    protected static ?string $model = Subcategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('description')
                    ->required()
                    ->maxLength(255),

                SpatieMediaLibraryFileUpload::make('Image')
                    ->collection(\App\Enum\Image\SubcategoryEnum::Subcategory->value)

                    ->required(),

                Forms\Components\Select::make('status')
                    ->required()
                    ->options(
                        collect(\App\Enum\Status\SubcategoryEnum::cases())
                            ->mapWithKeys(fn ($case) => [
                                $case->value => __('enums.tag.' . $case->value)
                            ])
                            ->toArray()
                    )->default(SubcategoryEnum::Active->value),
                Forms\Components\Select::make('category_id')->relationship('category', 'name',
                function (Builder $query) {
                    $query->where('status',CategoryEnum::Active->value);
                    return $query;
                })

                    ->required()
                    ,
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
                    ,
                Tables\Columns\SpatieMediaLibraryImageColumn::make('Image')
                    ->collection(\App\Enum\Image\SubcategoryEnum::Subcategory->value),

                TextColumn::make('status')
                    ->formatStateUsing(fn ($state) => __('enums.tag.' . $state->value)),
                Tables\Columns\TextColumn::make('category.name')
                    ->numeric()
                    ->sortable(),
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
                    ->query(fn(Builder $query): Builder => $query->where('status',SubcategoryEnum::Active->value)),
                Tables\Filters\Filter::make('InActive')
                    ->query(fn(Builder $query): Builder => $query->where('status',SubcategoryEnum::InActive->value)),
                 Tables\Filters\SelectFilter::make('category_id')
                    ->label('Name Category')

                    ->options(Category::where('status',CategoryEnum::Active->value)->get()->pluck('name', 'id')->toArray())
                    ->searchable(),])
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubcategories::route('/'),
            'create' => Pages\CreateSubcategory::route('/create'),
            'edit' => Pages\EditSubcategory::route('/{record}/edit'),
            'view'=>Pages\ViewSubcategory::route('/{record}'),
        ];
    }
}
