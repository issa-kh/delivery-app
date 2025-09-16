<?php

namespace App\Http\Resources\user;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'phone_number' => $this->phone_number,
            'country' => $this->country,
            'city' => $this->city,
            'street' => $this->street,
            'zipcode' => $this->zipcode,
            'facebook_link' => $this->facebook_link,
            'whatsapp_link' => $this->whatsapp_link,
            'instagram_link' => $this->instagram_link,
            'logo' => $this->logo ? url($this->logo) : null,
            'image' => $this->image ? url($this->image) : null,
        ];
    }
}
