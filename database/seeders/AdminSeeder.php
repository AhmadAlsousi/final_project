<?php

namespace Database\Seeders;

use App\Enum\GuardEnum;use Spatie\Permission\Models\Role;
use App\Models\Admin;
use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        Admin::create([
//            'name'=>'admin2',
//            'email'=>'alsousiahmad12@gmail.com',
//            'password'=>'12345678'
//        ]);


        $admin=Admin::where('email','alsousiahmad12@gmail.com')->first();
        $admin->assignRole('Admin');


//
//
//      $c=  Admin::where('id','4')->first();
//
//        $c->assignRole('Admin');

    }
}
