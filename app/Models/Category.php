<?php

namespace App\Models;

use AnourValar\EloquentSerialize\Service;
use App\Enum\Image\CategoryEnum;
use App\Enum\Status\CityEnum;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;


class Category extends Model implements HasMedia
{
    use InteractsWithMedia,HasTranslations;
    public  $translatable = [ 'name','description'];
    protected $fillable=['name','description','total_number_of_subcategories','status'];
    protected $casts=['status'=>\App\Enum\Status\CategoryEnum::class];
    public function subcategories(){
        return $this->hasMany(Subcategory::class);
    }
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(CategoryEnum::MAIN_IMAGE_CATEGORY->value)->useDisk('category');
    }
    public function service()
    {
        return $this->hasMany(ServiceProvider::class);
    }
    public function becomeservice()
    {
        return $this->hasMany(BecomeProvider::class);
    }
}
