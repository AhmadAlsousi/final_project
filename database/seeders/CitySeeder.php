<?php

namespace Database\Seeders;

use App\Enum\DataCreate\City\EmiratesCitiesEnum;
use App\Enum\DataCreate\City\LebanonCitiesEnum;
use App\Enum\DataCreate\City\SyriaCitiesEnum;
use App\Enum\Status\CityEnum;
use App\Models\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $syria = SyriaCitiesEnum::cases();
        $lebanon = LebanonCitiesEnum::cases();
        $emirates = EmiratesCitiesEnum::cases();
        ///////////////////////syria/////////////////////////////////////////////////////////////////////
        foreach ($syria as $cities) {
            $city = City::where('name->en', str_replace("_", " ", $cities->name))->where('name->ar', $cities->value)->first();
            if (!$city) {
                $sy = City::create([
                    'status' => CityEnum::Active->value,
                    'state_id' => 1
                ]);
                $sy->setTranslations('name', [
                    'en' => str_replace("_", " ", $cities->name),
                    'ar' => $cities->value,
                ]);
                $sy->save();
            }
        }
///////////////////lebanon///////////////////////////////////////////////////////////////////////////
        foreach ($lebanon as $cities) {
            $city = City::where('name->en', str_replace("_", " ", $cities->name))->where('name->ar', $cities->value)->first();
            if (!$city) {
                $ln = City::create([
                    'status' => CityEnum::Active->value,
                    'state_id' => 3
                ]);
                $ln->setTranslations('name', [
                    'en' => str_replace("_", " ", $cities->name),
                    'ar' => $cities->value,
                ]);
                $ln->save();
            }
        }
////////////////////////////emirates//////////////////////////////////////////////////////////////////////////
        foreach ($emirates as $cities) {
            $city = City::where('name->en', str_replace("_", " ", $cities->name))->where('name->ar', $cities->value)->first();
            if (!$city) {
                $em = City::create([
                    'status' => CityEnum::Active->value,
                    'state_id' => 2
                ]);
                $em->setTranslations('name', [
                    'en' => str_replace("_", " ", $cities->name),
                    'ar' => $cities->value,
                ]);
                $em->save();
            }
        }
    }
}
