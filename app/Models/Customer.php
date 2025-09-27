<?php

namespace App\Models;

use App\Enum\Image\CustomerEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Jeffgreco13\FilamentBreezy\Traits\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Permission\Traits\HasRoles;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
class Customer extends Authenticatable implements HasMedia
{
    use HasApiTokens, HasRoles, InteractsWithMedia,TwoFactorAuthenticatable;

    protected $fillable = ['first_name', 'last_name', 'phone', 'password', 'city_id', 'state_id', 'code_verify','status'];


    public function city()
    {
        return $this->belongsTo(City::class);
    }
    public function state()
    {
        return $this->belongsTo(State::class);
    }
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(CustomerEnum::Image_Customer->value)->useDisk(CustomerEnum::Image_Customer->value);
    }

    protected $casts=[
        'status'=>\App\Enum\Status\CustomerEnum::class,
        'password'=>'hashed'
    ];
    public  function getNameAttribute(){
        return $this->first_name.' '.$this->last_name;

    }
}
