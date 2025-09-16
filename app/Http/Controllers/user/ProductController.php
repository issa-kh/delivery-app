<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Http\Resources\user\ProductResource;
use App\Models\Evaluation;
use App\Models\Product;
use App\Models\User;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    use ApiTrait;
    //
    public function index(){
        $products = Product::all();
        if($products->isEmpty()){
            return $this->failureResponse('there is not any products',404);
        }
        return $this->successResponse('success',200,ProductResource::collection($products));
    }
    public function show($id){
        $product = Product::find($id);
        if(!$product){
            return $this->failureResponse('product is not found',404);
        }
        return $this->successResponse('succeess',200,new ProductResource($product));
    }
    public function toggleLike(Request $request,$product_id){
        $product = Product::find($product_id);
        if(!$product){
            return $this->failureResponse('product is not found',404);
        }
        $user = Auth::user();
        $user = User::find($user->id);
        if($user->likedProducts()->where('product_id',$product_id)->exists()){
            $user->likedProducts()->detach($product_id);
            return $this->successResponse('product is unliked successfully',200);
        }
        $user->likedProducts()->attach($product_id);
        return $this->successResponse('product is liked successfully',200);
    }
    public function likedProducts(){
        $user = Auth::user();
        $likedProducts = $user->likedProducts;
        if($likedProducts->isEmpty()){
            return $this->failureResponse('there is not any liked products',404);
        }
        return $this->successResponse('success',200,ProductResource::collection($likedProducts));
        
    }
    public function topOrderedProducts(){
        $topOrdered = Product::orderBy('sales')->limit(5)->get();
        return $this->successResponse('sucess',200,ProductResource::collection($topOrdered));
    }
    public function evaluateProduct(Request $request, $id){
        $product = Product::find($id);
        if(!$product){
            return $this->failureResponse('product is not found',404);
        }
        $validator = Validator::make($request->all(),[ 
            'evaluation' => ['required','integer','in:1,2,3,4,5']
        ]);
        if($validator->fails()){
            return $this->failureResponse($validator->errors(),422);
        }
        if($product->evaluations()->where('user_id','=',Auth::user()->id)->exists()){
            $product->evaluations()->where('user_id','=',Auth::user()->id)->update([
                'evaluation' => $request->evaluation
            ]);
        }
        else{
            $product->evaluations()->create([
                'user_id' => Auth::user()->id,
                'evaluation' => $request->evaluation
            ]);
        }
        $evaluation_sum = Evaluation::where('product_id','=',$id)->sum('evaluation');
        $evaluation_count = Evaluation::where('product_id','=',$id)->count();
        $product->evaluation = round($evaluation_sum / $evaluation_count);
        $product->save();
        return $this->successResponse('success',200);

    }
}
