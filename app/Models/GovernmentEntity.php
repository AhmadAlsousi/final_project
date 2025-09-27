<?php

namespace App\Models;

use App\Enum\Image\EntitiesEnum;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Translatable\HasTranslations;

class GovernmentEntity extends Model implements HasMedia
{

    use InteractsWithMedia,HasTranslations;
    public  $translatable = [ 'name'];
    protected $fillable=['name','phone','Facebook','Instagram','status'];
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(EntitiesEnum::Entities->value)->useDisk(EntitiesEnum::Entities->value);
    }
    protected $casts=[
        'status'=>  \App\Enum\Status\EntitiesEnum::class,
       'phone'=>'array',
    ];

}
