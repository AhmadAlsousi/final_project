<?php

namespace App\Http\Resources\Customer\Provider;

use App\Enum\Image\OfferEnum;
use App\Enum\Image\ProviderEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
//            'name'=>$this->name,
            'Shop Name'=>$this->shop_name,
            'image'=>$this->getFirstMediaUrl(ProviderEnum::Service_PROVIDER->value),
            'Gallery'=>$this->getFirstMediaUrl(ProviderEnum::Gallery_Provider->value),
            'offers' => $this->whenLoaded('offers', function () {
                // تحقق من وجود عرض نشط داخل العلاقة
                $activeOffer = $this->offers()->Where('status', 'Active')->first();

                return $activeOffer
                    ? $activeOffer->getFirstMediaUrl(OfferEnum::Offers_Image->value)
                    : null;

            }),

            'tags'=>$this->whenLoaded('tags',function($tags){
                return $tags->pluck( 'name');
            }),
            'category'=>$this->whenLoaded('category',function($category){
                return $category->name;
            }
            ),
            'subcategory'=>$this->whenLoaded('subcategory',function($subcategory){
                return $subcategory->name;
            }),
            'description'=>$this->description,
            'state'=>$this->whenLoaded('state',function($state){

                return $state->name;
            }),
            'city'=>$this->whenLoaded('city',function($city){
                return $city->name;
            }),

            'phone'=>$this->phone,
            'whatsapp'=>$this->whenNotNull($this->whatsapp),
            'facebook'=>$this->whenNotNull($this->facebook),
            'instagram'=>$this->whenNotNull($this->instagram),

        ];
    }
}
