<?php

namespace App\Filament\Resources;

use App\Enum\Status\ContactUS_Enum;
use App\Filament\Resources\ContactUSResource\Pages;
use App\Filament\Resources\ContactUSResource\RelationManagers;
use App\Models\ContactUS;
//use Filament\Actions\Action;
use Filament\Tables\Actions\Action;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContactUSResource extends Resource
{
    protected static ?string $navigationLabel = 'Contact US';
    public static function canCreate(): bool
    {
        return false;
    }
    protected static ?string $model = ContactUS::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('status')
                    ->required()
                    ->options(
                        collect(\App\Enum\Status\ContactUS_Enum::cases())
                            ->mapWithKeys(fn ($case) => [
                                $case->value => __('enums.tag.' . $case->value)
                            ])
                            ->toArray()
                    )->default(ContactUS_Enum::Read->value),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('username')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('message')
                   ,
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
                Tables\Filters\Filter::make('Read')
                ->query(fn(Builder $query)=>$query->where('status',ContactUS_Enum::Read)),
                Tables\Filters\Filter::make('Unread')
                    ->query(fn(Builder $query)=>$query->where('status',ContactUS_Enum::Unread))
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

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
            'index' => Pages\ListContactUS::route('/'),

        ];
    }
}
