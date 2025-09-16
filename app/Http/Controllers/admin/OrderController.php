<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    //
    public function index(){
        $orders = Order::orderBy('created_at','desc')->get();
        return view('orders.index',[
            'orders' => $orders
        ]);
    }
    public function show($id){
        $order = Order::findOrFail($id);
        return view('orders.show',[
            'order' => $order
        ]);
    }
}
