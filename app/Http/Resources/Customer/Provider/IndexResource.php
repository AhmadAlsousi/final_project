<?php

namespace App\Http\Resources\Customer\Provider;

use App\Enum\Image\ProviderEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'Shop Name'=>$this->shop_name,
            'image'=>$this->getFirstMediaUrl(ProviderEnum::Service_PROVIDER->value),
            'tags' => $this->whenLoaded('tags', function () {
                return $this->tags->map(function ($tag) {
                    return $tag->name;
                });
            }),

            'number of views'=>$this->views()->count(),
        ];
    }
}
