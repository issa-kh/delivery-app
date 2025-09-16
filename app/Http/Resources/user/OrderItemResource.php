<?php

namespace App\Http\Resources\user;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->product->name,
            'image' => $this->product->image ? url($this->product->image) : null,
            'price' => $this->price,
            'quantity' => $this->quantity
        ];
    }
}
