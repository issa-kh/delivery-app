@extends('layouts.app')
@section('title')
Dashboard
@endsection

@section('content')


<!-- Order Summary Section -->
<div class="row mt-2">
    <div class="col-md-3" >
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Orders</h5>
                <p class="card-text">{{$orders_count}}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Products</h5>
                <p class="card-text">{{$products_count}}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Categories</h5>
                <p class="card-text">{{$categories_count}}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5 class="card-title">Users</h5>
                <p class="card-text">{{$users_count}}</p>
            </div>
        </div>
    </div>
</div>

<!-- Active Orders Table -->
<h3>Active Orders</h3>
<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer Name</th>
                <th>Status</th>
                <th>Estimated Delivery Time</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($recent_orders as $order)
            <tr>
                <td>{{$order->id}}</td>
                <td>{{$order->user->name}}</td>
                <td>{{$order->total}}</td>
                <td>{{$order->delivery_duration}} min</td>
            </tr>
            @endforeach
           
            </tr>
            <!-- More orders -->
        </tbody>
    </table>
</div>

<!-- Performance Overview and Quick Stats -->
<div class="row">
    
    <div class="col-md-6">
        <h3>Quick Stats</h3>
        <ul class="list-group">
            <li class="list-group-item">Revenue: $ {{$revenue}}</li>
            <li class="list-group-item">Top Ordered Dish: {{$top_ordered_product}}</li>
        </ul>
    </div>
</div>
@endsection
