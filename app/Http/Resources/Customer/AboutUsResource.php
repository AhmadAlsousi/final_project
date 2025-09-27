<?php

namespace App\Http\Resources\Customer;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AboutUsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'content'=>$this->content,
            'phone'=>$this->phone,
            'facebook'=>$this->whenNotNull($this->facebook),
            'instagram'=>$this->whenNotNull($this->instagram)

        ];
    }
}
