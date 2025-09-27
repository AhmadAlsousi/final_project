<?php

namespace App\Models;

use AnourValar\EloquentSerialize\Service;
use App\Enum\Status\CityEnum;
use App\Enum\Status\StateEnum;
use Illuminate\Database\Eloquent\Model;

use Spatie\Translatable\HasTranslations;

class City extends Model
{
   use HasTranslations;
   protected $translatable = ['name'];

    protected $fillable = ['name', 'state_id', 'status'];
    protected $casts=['status'=>CityEnum::class];

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function becomeprovider()
    {
        return $this->hasMany(BecomeProvider::class);
    }
    public function customers()
    {
    return $this->hasMany(Customer::class);
    }
    public function services(){
        return $this->hasMany(ServiceProvider::class);
    }

}
