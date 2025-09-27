<?php

namespace Database\Seeders;

use App\Enum\PermissionEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permission =  PermissionEnum::cases();
        foreach ($permission as $permissions) {
           $per= Permission::where('name',$permissions->value)->first();
            if (!$per) {
                Permission::create(['name' => $permissions->value,'guard_name' => $permissions->guard()]);
            }
        }
    }
}
