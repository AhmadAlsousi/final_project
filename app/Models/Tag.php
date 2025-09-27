<?php

namespace App\Models;

use App\Enum\Status\Tag\TagEnum;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable=['name','status','Total_Number_of_service_providers_that_use_this_tag'];
    public function serviceProviders() {
        return $this->belongsToMany(ServiceProvider::class, 'tag_service_providers', 'tag_id', 'service_provider_id');
    }
    protected $casts=[

    'status' => \App\Enum\Status\Tag\TagEnum::class,


    ];

}

