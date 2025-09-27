<?php

namespace App\Filament\Resources;

use App\Enum\Image\CategoryEnum;
use App\Enum\Image\ProviderEnum;
use App\Enum\Permission\StatusEnum;
use App\Enum\Status\ServiceProviderEnum;
use App\Filament\Resources\BecomeProviderResource\Pages;
use App\Filament\Resources\BecomeProviderResource\RelationManagers;
use App\Models\BecomeProvider;
use App\Models\City;
use App\Models\ServiceProvider;
use App\Models\Subcategory;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BecomeProviderResource extends Resource
{
    protected static ?string $model = BecomeProvider::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('status')->default('unread'),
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
                Tables\Columns\TextColumn::make('category.name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('subcategory.name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->searchable(),
                Tables\Columns\TextColumn::make('state.name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('city.name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('whatsapp')
                    ->getStateUsing(function ($record) {
                        return empty($record->whatsapp) ? 'unavailable' : $record->whatsapp;
                    }),


                Tables\Columns\TextColumn::make('facebook')
                    ->getStateUsing(function ($record) {
                        return empty($record->whatsapp) ? 'unavailable' : $record->whatsapp;
                    }),
                Tables\Columns\TextColumn::make('instagram')
                    ->getStateUsing(function ($record) {
                        return empty($record->whatsapp) ? 'unavailable' : $record->whatsapp;
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->searchable()->color('primary'),

            ])
            ->filters([
                //
            ])
            ->actions([

                Tables\Actions\Action::make('activate')
                    ->label('accept')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
//                    ->visible(function ($record) {
//                        if($record->status == 'unread'){
//                            return  $record;
//                        }
//
//                    })

                    ->action(
                        function ($record) {
                            BecomeProvider::where('id', $record->id)->update([
                                'status' => 'read',
                            ]);

                            $data = $record->toArray();
                            $data['status'] = 'inactive';
                            $x = ServiceProvider::create($data);
                                $media = $record->getMedia(ProviderEnum::Order_Provider->value);
//                                dd($media);
                            if ($media->isNotEmpty()) {
                                $firstMedia = $media->first();

                                if ($firstMedia && $firstMedia->getPath()) {
                                    $x->copyMedia($firstMedia->getPath())
                                        ->toMediaCollection(ProviderEnum::Service_PROVIDER->value);
                                }
                            }


                        }
                    )                            ->visible(fn ($record) => $record->status !== 'read'),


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
            'index' => Pages\ListBecomeProviders::route('/'),
            'create' => Pages\CreateBecomeProvider::route('/create'),
            'edit' => Pages\EditBecomeProvider::route('/{record}/edit'),
        ];
    }
}
