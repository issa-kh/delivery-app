<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function create(){
        $products_count = Product::get()->count();
        $categories_count = Category::get()->count();
        $orders_count = Order::get()->count();
        $users_count = User::where('role','=','user')->get()->count();
        $recent_orders = Order::OrderBy('created_at','desc')->limit(2)->get();
        $top_ordered_product = Product::OrderBy('sales','desc')->first();
        $revenue = Order::sum('total');
        return view('dashboard',[
            'products_count' => $products_count,
            'categories_count' => $categories_count,
            'orders_count' => $orders_count,
            'users_count' => $users_count,
            'recent_orders' => $recent_orders,
            'top_ordered_product' => $top_ordered_product->name,
            'revenue' => $revenue
        ]);
    }
}
