<?php

namespace App\Http\Resources\Customer\Offers;

use App\Enum\Image\OfferEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexOfferResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'Offer Image'=>$this->getFirstMediaUrl(OfferEnum::Offers_Image->value),
            'service_provider'=>$this->whenLoaded('serviceProvider',function($service_provider){
                return $service_provider->name;
            })
        ];
    }
}
