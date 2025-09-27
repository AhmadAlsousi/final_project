<?php

namespace App\Filament\Resources;

use App\Enum\Image\CategoryEnum;
use App\Enum\Permission\StatusEnum;
use App\Enum\Status\ServiceProviderEnum;
use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Filament\Resources\CategoryResource\RelationManagers\SubcategorirsRelationManager;
use App\Models\Category;
use App\Models\Subcategory;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\Concerns\Translatable;

class CategoryResource extends Resource
{
    use Translatable;

    protected static ?string $model = Category::class;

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
                    ->collection(CategoryEnum::MAIN_IMAGE_CATEGORY->value)
                    ->required()
                ,

                    Forms\Components\Select::make('status')
                        ->required()
                        ->options(
                            collect(\App\Enum\Status\CategoryEnum::cases())
                                ->mapWithKeys(fn ($case) => [
                                    $case->value => __('enums.tag.' . $case->value)
                                ])
                                ->toArray()

                    )->default(\App\Enum\Status\CategoryEnum::Active->value),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()

                ,
                Tables\Columns\TextColumn::make('description')
                  ,

                Tables\Columns\TextColumn::make('total_number_of_subcategories')

                    ->getStateUsing(
                        function ($record) {
                            $subcategories = Category::where('id', $record->id)->first();
//                            $used=$subcategories->subcategories()->count();
                            if ($subcategories) {
                                $subcategories->total_number_of_subcategories = $subcategories->subcategories()->count();
                            $subcategories->save();
                           return $subcategories->total_number_of_subcategories;
                            }
                            else{
                                return 0;
                            }

//                            return $subcategories ? $subcategories->subcategories()->count() : 0;
                        }
                    )
                ,
                Tables\Columns\SpatieMediaLibraryImageColumn::make('Image')
                    ->collection(CategoryEnum::MAIN_IMAGE_CATEGORY->value)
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
                ])

            ])->recordUrl(function ($record){
                return static::getUrl('view',['record'=>$record]);
            }) ;
    }

    public static function getRelations(): array
    {
        return [
            SubcategorirsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
            'view'=>Pages\ViewCategory::route('/{record}'),
        ];
    }
}
