<?php

namespace App\Filament\Resources\RolePermissionResource\Pages;

use App\Filament\Resources\RolePermissionResource;
use App\Models\RolePermission;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Role;
use Filament\Actions\Action;



class EditRolePermission extends EditRecord
{
    protected static string $resource = RolePermissionResource::class;
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('deleteWithLogic')
                ->label('Delete')
                ->requiresConfirmation()
                ->color('danger')
                ->icon('heroicon-o-trash')
                ->action(function () {

                    $record = $this->record; // السجل الحالي
                    Role::where('name', $record->name_Role)->delete();
                    $record->delete();
                    \Filament\Notifications\Notification::make()
                        ->title("تم الحذف")
                        ->success()
                        ->send();
                    $this->redirect($this->getResource()::getUrl('index'));
                }),

        ];
    }
    protected function mutateFormDataBeforeSave(array $data ): array{
//       dd($data);
        $role=Role::where('name',$this->record->name_Role)->first();

        $role->update(
            [
                'name'=>$data['name_Role'],
                'guard_name'=>$data['for_guard'],
                'status'=>$data['status'],
            ]
        );
        foreach ($data['permission'] as $permission) {
            $role->givePermissionTo($permission);
        }
        return $data;
    }
}
