<?php

namespace App\Http\Resources\user;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ProductResource extends JsonResource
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
            'price' => $this->price,
            'image' => $this->image ? url($this->image) : null,
            'is_liked' => $this->likedByUsers->where('id','=',Auth::user()->id)->isEmpty() ? false : true,//->where()->isEmpty() ? false : true,
            'category' => $this->category->name    
        ];
    }
}
