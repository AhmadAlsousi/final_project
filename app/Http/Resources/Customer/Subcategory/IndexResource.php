<?php

namespace App\Http\Resources\Customer\Subcategory;

use App\Enum\Image\SubcategoryEnum;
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
            'name_en'=>$this->getTranslation('name','en'),
            'name_ar'=>$this->getTranslation('name','ar'),
            'media'=>$this->getFirstMediaUrl(SubcategoryEnum::Subcategory->value)
        ];
    }
}
