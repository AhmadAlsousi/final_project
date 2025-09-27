<?php

namespace App\Models;

use AnourValar\EloquentSerialize\Service;
use App\Enum\Image\CategoryEnum;
use App\Enum\Image\SubcategoryEnum;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

class Subcategory extends Model implements HasMedia
{use InteractsWithMedia,HasTranslations;
    use InteractsWithMedia;
    public  $translatable = [ 'name','description'];

    protected $fillable=['name','description','category_name','status','category_id'];
    protected $casts=['status'=>\App\Enum\Status\SubcategoryEnum::class];
    public function registerMediaCollections(): void{
        $this->addMediaCollection(SubcategoryEnum::Subcategory->value)->useDisk(SubcategoryEnum::Subcategory->value);
    }
    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function service(){
        return $this->hasMany(ServiceProvider::class);
    }

}
