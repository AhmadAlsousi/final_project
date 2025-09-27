<?php

namespace App\Models;

use AnourValar\EloquentSerialize\Service;
use App\Enum\Status\StateEnum;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
class State extends Model
{
    use HasTranslations;
    protected $translatable = ['name'];
    protected $fillable=['name','Total Number of cities','status'];
    protected $casts=['status'=>StateEnum::class];
    public function cites()
    {
        return $this->hasMany(City::class);
    }
    public function services()
    {
        return $this->hasMany(ServiceProvider::class);
    }
    public function becomeprovider(){
        return $this->hasMany(BecomeProvider::class);
    }
    public function customers()
    {
        return $this->hasMany(Customer::class);
    }
}
