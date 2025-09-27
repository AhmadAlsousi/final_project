<?php

namespace App\Filament\Resources\OfferResource\RelationManagers;

use App\Enum\Image\OfferEnum;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OffersRelationManager extends RelationManager
{
    protected static string $relationship = 'offers';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('service_provider_id')->relationship('serviceprovider', 'name')
                   ->label('Service Provider')
                    ->default(fn ($livewire) => $livewire->ownerRecord->id)
                ->disabled(),

                SpatieMediaLibraryFileUpload::make('Image')
                    ->collection(\App\Enum\Image\OfferEnum::Offers_Image->value)
                    ->required(),
                Forms\Components\DatePicker::make('start_date')
                    ->default(fn ($livewire) => $livewire->ownerRecord->start_date)
                ->disabled(),
                Forms\Components\DatePicker::make('Expiry_date')
                    ->default(fn ($livewire) => $livewire->ownerRecord->start_date)
                    ->disabled(),
                Forms\Components\Select::make('status')
                    ->required()
                    ->options(function () {
                        $status = \App\Enum\Status\OfferEnum::cases();
                        foreach ($status as $s) {
                            $st[$s->value] = $s->value;
                        }
                        return $st;
                    }
                    )->default('active'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
//                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('Image')
                    ->collection(OfferEnum::Offers_Image->value)->height(300),
                Tables\Columns\TextColumn::make('status')
                    ,
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
