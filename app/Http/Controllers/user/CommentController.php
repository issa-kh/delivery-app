<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Http\Resources\user\CommentResource;
use App\Models\Product;
use App\Models\User;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    //
    use ApiTrait;
    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'comment' => ['required','string'],
            'product_id' => ['required','exists:products,id'],
        ]);
        if($validator->fails()){
            return $this->failureResponse($validator->errors(),422);
        }
        $user = User::find(Auth::user()->id);
        $user->comments()->create([
            'comment' => $request->comment,
            'product_id' => $request->product_id,
        ]);
        return $this->successResponse('comment created successfully',201);
    }
    public function index($product_id){
        $product = Product::find($product_id);
        if(!$product){
            return $this->failureResponse('product is not found',404);
        }
        $comments = $product->comments;
        if($comments->isEmpty()){
            return $this->failureResponse('there is not any comments',404);
        }
        return $this->successResponse('success',200,CommentResource::collection($comments));

    }
}
