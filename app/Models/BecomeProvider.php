<?php

namespace App\Models;

use App\Enum\Image\CategoryEnum;
use App\Enum\Image\ProviderEnum;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
class BecomeProvider extends Model  implements HasMedia
{
    use InteractsWithMedia;
    protected $guarded=['id'];
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(ProviderEnum::Order_Provider->value)->useDisk('order-provider');
    }
    public function category()
{
    return $this->belongsTo(Category::class);
}
public function subcategory(){
        return $this->belongsTo(Subcategory::class);
}
public function state(){
        return $this->belongsTo(State::class);
}
public function city(){
        return $this->belongsTo(City::class);
}





}
