<?php

namespace App\Http\Resources\Customer;

use App\Models\PrivacyPolicy;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PrivacyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'policy'=>$this->policy,
        ];
    }
}
