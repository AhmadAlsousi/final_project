<?php

namespace App\Models;

use App\Enum\Image\ProviderEnum;
use App\Enum\Status\ServiceProviderEnum;
use Illuminate\Database\Eloquent\Model;
use BalajiDharma\LaravelViewable\Traits\HasViewable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;


class ServiceProvider extends Authenticatable implements FilamentUser,HasMedia

{
    public function canAccessPanel(Panel $panel): bool
    {
        return true; // أو تحقق من شرط مثل is_active
    }

    use HasViewable, InteractsWithMedia;


    protected $guarded = ['id'];
    protected $casts=['status'=>ServiceProviderEnum::class,
    'password'=>'hashed'
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(ProviderEnum::Service_PROVIDER->value)->useDisk(ProviderEnum::Service_PROVIDER->value);
        $this->addMediaCollection(ProviderEnum::Gallery_Provider->value)->useDisk(ProviderEnum::Gallery_Provider->value);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'tag_service_providers', 'service_provider_id', 'tag_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function slider()
    {
        return $this->hasMany(Slider::class);
    }

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }
    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

}
