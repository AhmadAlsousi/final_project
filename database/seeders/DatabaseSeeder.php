<?php

namespace Database\Seeders;

use App\Enum\DataCreate\CategoryDataEnum;
use App\Enum\DataCreate\CityEnum;
use App\Enum\DataCreate\StateEnum;
use App\Models\City;
use App\Models\State;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

//State::
        $this->call([
//            AdminSeeder::class,
            PermissionSeeder::class,
            StateSeeder::class,
            CitySeeder::class,
            GovernmentESeeder::class,
            CategorySeeder::class,
            SubcategorySeeder::class,

        ]);

    }
}
