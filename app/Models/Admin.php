<?php

namespace App\Models;

use App\Enum\Image\AvatarEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;


class Admin extends Authenticatable implements HasMedia
{

    use HasRoles ,InteractsWithMedia;

    protected $guarded='admin';
    protected $fillable=['name','email','password'];
    protected $hidden = ['password'];
    protected $casts=['password'=>'hashed'];
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(AvatarEnum::Avatar->value)->useDisk(AvatarEnum::Avatar->value);
    }
}
