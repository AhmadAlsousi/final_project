<?php

namespace App\Filament\Resources\RolePermissionResource\Pages;

use App\Filament\Resources\RolePermissionResource;
use App\Models\RolePermission;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class CreateRolePermission extends CreateRecord
{
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }


    protected static string $resource = RolePermissionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
//        dd($data['permission']);
//dd($data);
        $role=Role::create([
            'name'=>$data['name_Role'],
            'guard_name'=>$data['for_guard'],
            'status'=>$data['status'],
        ]);
//dd($data['permissions']);
        foreach ($data['permission'] as $permission){

        $role->givePermissionTo($permission);}
        return $data;
        // تنفيذ كود بعد الإنشاء
//        \Log::info('After create', ['id' => $record->id]);
    }


}
