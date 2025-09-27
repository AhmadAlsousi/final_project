<?php

namespace App\Models;

use App\Enum\Image\OfferEnum;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
class Offer extends Model implements HasMedia
{
    use InteractsWithMedia;
    protected $fillable=['title','service_provider_id','start_date','Expiry_date','status'];
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(OfferEnum::Offers_Image->value)->useDisk(OfferEnum::Offers_Image->value);


    }
public function serviceProvider(){
    return $this->belongsTo(ServiceProvider::class);
}

}
