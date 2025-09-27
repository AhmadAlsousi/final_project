<?php

namespace App\Filament\Resources;

use App\Enum\Notification\NotificationEnum;
use App\Enum\Status\CustomerEnum;
use App\Filament\Resources\NotificationResource\Pages;
use App\Filament\Resources\NotificationResource\RelationManagers;
use App\Models\Customer;
use App\Models\Notification;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TimePicker;

class NotificationResource extends Resource
{
    protected static ?string $model = Notification::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('body')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Select::make('send_to')
                    ->required()
                    ->options(
                        function (){
                           $notification= NotificationEnum::cases();
                           foreach ($notification as $notifications){
                               $note[$notifications->value]=$notifications->value;

                           }
                           return $note;

                        }
                    )->reactive(),
                Forms\Components\Select::make('user_name')
                    ->options(function () {
                        return Customer::where('status', CustomerEnum::Active->value)
                            ->get()
                            ->mapWithKeys(fn ($customer) => [$customer->id => $customer->name])
                            ->toArray();

                    })    ->disabled(fn (callable $get) => $get('send_to') === 'All'),



                Forms\Components\DatePicker::make('date')
                    ->required()
                    ->minDate(\Carbon\Carbon::now()->subHours(12))
                ->default(\Carbon\Carbon::now())
                ,


                Forms\Components\TimePicker::make('time')
                    ->required()->default(now())

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('send_to')
                    ->searchable(),
                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('time'),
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
                //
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
            'index' => Pages\ListNotifications::route('/'),
            'create' => Pages\CreateNotification::route('/create'),
            'edit' => Pages\EditNotification::route('/{record}/edit'),
        ];
    }
}
