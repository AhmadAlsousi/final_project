<?php

namespace App\Filament\Resources;
use App\Models\RolePermissions;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Collection;
use App\Enum\Permission\Guard_nameEnum;
use App\Enum\PermissionEnum;
use App\Filament\Resources\RolePermissionResource\Pages;
use App\Filament\Resources\RolePermissionResource\RelationManagers;
use App\Models\RolePermission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Spatie\Permission\Models\Role;

class RolePermissionResource extends Resource
{
    protected static ?string $model = RolePermissions::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name_Role')

                    ->required()
                    ->rules('unique:role_permissions,name_Role')
                    ,
                Forms\Components\Select::make('permission')
                   ->options(
                       function (){
                        $permission=PermissionEnum::cases();
                        foreach ($permission as $permissions){
                            $per[$permissions->value]=$permissions->value;

                        }

                        return $per;
                       }
                   )->multiple()
                    , Forms\Components\Select::make('for_guard')
                    ->options(
                        function (){
                            $guard=Guard_nameEnum::cases();
                            foreach ($guard as $guards){
                                $name[$guards->value]=$guards->value;

                            }
//                            dd($name);
                            return $name;
                        }
                    )->required(),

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
                Tables\Columns\TextColumn::make('name_Role')

                    ->sortable(),
                Tables\Columns\TextColumn::make('number_of_users')
                    ->getStateUsing(
                        function ($record){
                            $role=Role::where('name',$record->name)->first();
                         return $role?  $role->users()->count():0;

                        }

                    ),

                TextColumn::make('status')
                    ->formatStateUsing(fn ($state) => __('enums.tag.' . $state))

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
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('Delete')
                        ->label('Delete')
                        ->requiresConfirmation()
                        ->action(function (Collection $records) {
                            foreach ($records as $record) {
                                // منطق قبل الحذف
                                $role = Role::where('name', $record->name_Role)->first();
                             $role->delete();

                                // حذف السجل
                                $record->delete();
                            }
                        })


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
            'index' => Pages\ListRolePermissions::route('/'),
            'create' => Pages\CreateRolePermission::route('/create'),
            'edit' => Pages\EditRolePermission::route('/{record}/edit'),
        ];
    }
    public static function beforeBulkDelete(): ?\Closure
    {
        return function (Collection $records) {
            foreach ($records as $record) {
            dd('as');
            }
        };
    }
//    public static function getNavigationGroup(): ?string
//    {
//        return 'إدارة المستخدمين'; // الاسم الجديد للقائمة
//    }
//    public static function getNavigationLabel(): string
//    {
//        return 'المستخدمون'; // الاسم الذي يظهر في القائمة
//    }




}
