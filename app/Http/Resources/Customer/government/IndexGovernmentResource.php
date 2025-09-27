<?php

namespace App\Http\Resources\Customer\government;

use App\Enum\Image\EntitiesEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexGovernmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'image'=>$this->getFirstMediaUrl(EntitiesEnum::Entities->value),
            'name'=>$this->name,

            'phone'=>$this->phone,
            'facebook'=>$this->whenNotNull($this->Facebook),
            'instagram'=>$this->whenNotNull($this->Instagram),
        ];
    }
}
