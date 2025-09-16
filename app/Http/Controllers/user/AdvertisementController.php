<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Http\Resources\user\AdvertisementResource;
use App\Models\Advertisement;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;

class AdvertisementController extends Controller
{
    use ApiTrait;
    //
    public function index(){
        $advertisements = Advertisement::orderBy('created_at')->limit(5)->get();
        if($advertisements->isEmpty()){
            return $this->failureResponse('there is not any advertisements',404);
        }
        return $this->successResponse('success',200,AdvertisementResource::collection($advertisements));
    }
}
