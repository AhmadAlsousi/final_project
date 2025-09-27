<?php

namespace Database\Seeders;

use App\Enum\DataCreate\StateEnum;
use App\Models\State;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $state=StateEnum::cases();
        foreach ($state as $states) {
            $x=State::where('name->en',str_replace("_"," ",$states->name) )->where('name->ar',$states->value)->first();
//         dd($x);
            if (!$x){
                $c= State::create([
                    'status' => \App\Enum\Status\StateEnum::Active->value,
                ]);
                $c->setTranslations('name', [
                    'en' =>str_replace("_"," ",$states->name) ,
                    'ar' => $states->value,

                ]);
                $c->save();


            }



        }

}
}
