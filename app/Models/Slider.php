<?php

namespace App\Models;

use App\Enum\Image\SliderEnum;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
class Slider extends Model implements HasMedia
{
    use  InteractsWithMedia;

    protected $fillable=['title','service_provider_id','CreationDate','status'];
    public function service_provider(){
        return $this->belongsTo(ServiceProvider::class);
    }
    public function registerMediaCollections(): void
    {
        $this->addMediaConversion(SliderEnum::Slider->value)->useDisk(SliderEnum::Slider->value);
    }
}
