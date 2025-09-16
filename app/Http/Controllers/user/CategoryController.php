<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Http\Resources\user\CategoryResource;
use App\Models\Category;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use ApiTrait;
    //
    public function index(){
        $categories = Category::with('products')->get();
        if($categories->isEmpty()){
            return $this->failureResponse('there is not any category',404);        
        }
        return $this->successResponse('success',200,CategoryResource::collection($categories));
    }
    public function show($id){
        $category = Category::with('products')->find($id);
        if(!$category){
            return $this->failureResponse('category is not found',404);
        }
        return $this->successResponse('success',200,new CategoryResource($category));
    }
}
