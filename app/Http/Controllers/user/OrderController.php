<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Http\Resources\user\OrderResource;
use App\Models\Order;
use App\Models\Product;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    use ApiTrait;
    //
    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'order_items' => ['required','array'],
            'order_items.*' => ['required','array'],
            'order_items.*.product_id' => ['required','integer',Rule::exists('products', 'id')->whereNull('deleted_at')],
            'order_items.*.quantity' => ['required','min:1'],
        ]);
        if($validator->fails()){
            return $this->failureResponse($validator->errors(),422);
        }
        $productIds = array_column($request->order_items, 'product_id');
    
    if (count($productIds) !== count(array_unique($productIds))) {
        return $this->failureResponse('Duplicate products are not allowed in the same order.',422);
    }
    $order = Order::create([
        'user_id' =>Auth::user()->id
    ]);
    
    $items = $request->input('order_items');
    $total = 0;
    foreach($items as $item){
        $product = Product::find($item['product_id']);
        $order->orderItems()->create([
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
            'price' => $product->price
        
        ]);
        
        $product->update([
            'sales' => $product->sales + $item['quantity']
        ]);
        $total = $total + ( $item['quantity'] * $product->price);
    }
    $order->total = $total;
        $order->save();
    return $this->successResponse('success',200);

    }
    public function index(){
        $user = Auth::user();
        $orders = Order::with('orderItems')->where('user_id','=',$user->id)->get();
        if($orders->isEmpty()){
            return $this->failureResponse('there is not any orders',404);
        }
        return $this->successResponse('success',200,OrderResource::collection($orders));
    }
    public function show($id){
        $order = Order::with('orderItems')->find($id);
        if(!$order){
            return $this->failureResponse('order is not found',404);
        }
        if(Auth::user()->id != $order->user_id){
            return $this->failureResponse('unauthorized',403);
        }
        return $this->successResponse('success',200,new OrderResource($order));
    }
}
