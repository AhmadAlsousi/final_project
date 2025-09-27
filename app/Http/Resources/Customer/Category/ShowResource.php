<?php

namespace App\Http\Resources\Customer\Category;

use App\Enum\Image\CategoryEnum;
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
            'name_en'=>$this->getTranslation('name','en'),
             'name_ar'=>$this->getTranslation('name','ar'),
            'image'=>$this->getFirstMediaUrl(CategoryEnum::MAIN_IMAGE_CATEGORY->value),
            'description'=>$this->description,
            'subcategory'=>$this->whenLoaded('subcategory'),
        ];
    }
}
