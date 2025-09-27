<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ManageNotificationsResource\Pages;
use App\Filament\Resources\ManageNotificationsResource\RelationManagers;
use App\Models\Customer;
use App\Models\ManageNotifications;
use App\Models\Notification;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ManageNotificationsResource extends Resource
{
    protected static ?string $model = Notification::class;
    protected static ?string $navigationLabel = 'Manage Notification';


    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
//    protected static bool $canCreate = false;




    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('number_of_set')
                    ->label('عدد المستخدمين الذين يرون الرسالة')
                    ->getStateUsing(function ($record) {
                        // دمج التاريخ والوقت في كائن Carbon
                        $messageDateTime = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $record->date . ' ' . $record->time);
                        // إذا كانت الرسالة موجهة لمستخدم معين
                        if (!empty($record->user_name)) {
                            $record->number_of_sent = 1;
                            $record->save();
                            return $record->number_of_sent;
                        }
                        // الرسالة عامة: نحسب عدد المستخدمين الذين تم إنشاؤهم قبل أو في نفس وقت الرسالة
                        $count= Customer::query()
                            ->where('created_at', '<=', $messageDateTime)

                            ->count();
                        // حفظ العدد في الحقل
                        $record->number_of_sent = $count;
                        $record->save();
                        return $record->number_of_sent;
                    }),




                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('time'),
            ])
            ->filters([
                //
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
    public static function canCreate(): bool
    {
        return false;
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
            'index' => Pages\ListManageNotifications::route('/'),
            'view'=>Pages\ViewMange\ViewMange::route('/{record}'),

        ];
    }
}
