<?php

namespace App\Http\Resources\Customer\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegisteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name'=>$this->FormattedName,
            'phone'=>$this->phone,
            'state'=>$this->whenLoaded('state'),
            'city'=>$this->city,
        ];
    }
}
