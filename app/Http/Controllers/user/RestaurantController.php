<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Http\Resources\user\RestaurantResource;
use App\Models\Restaurant;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    use ApiTrait;
    //
    public function information(){
        $restaurant = Restaurant::first();
        if(!$restaurant){
            return $this->failureResponse('restaurant information is not added',404);
        }
        return $this->successResponse('success',200, new RestaurantResource($restaurant));
    }
    public function imageView(){
        $restaurant = Restaurant::first();
        if(!$restaurant){
            return $this->failureResponse('restaurant image is not added',404);
        }
        $image = $restaurant->image;
        if(!$image){
            return $this->failureResponse('restaurant image is not added',404);
        }
        return $this->successResponse('success',200,url($image));
    }
}
