@extends('layouts.app')
@section('title')
Order
@endsection
@section('content')
<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>order-{{$order->id}}</h1>
    <div style="display: flex; gap: 10px">
    <h2>total:{{$order->total}}$</h2>
    <a href="{{route('admin.orders.index')}}" class="btn btn-secondary">orders</a>
    </div>
</div>
<?php $id =0; ?>
<table class="table table-striped">
    <thead>
      <tr>
        <th scope="col">id</th>
        <th scope="col">name</th>
        <th scope="col">image</th>
        <th scope="col">price</th>
        <th scope="col">quantity</th>
      </tr>
    </thead>
    <tbody>
        @foreach ($order->orderItems as $item)
      <tr>
        <th scope="row">{{++$id}}</th>
        <td>{{ $item->product->name }}</td>
        <td><img style = "width : 50px; height : 50px" src="{{ asset($item->product->image) }}" alt="" ></td>
        <td>{{$item->price  }}$</td>
        <td>{{ $item->quantity }}</td>
      </tr>
      @endforeach
      
           
            
      
    </tbody>
</table>


@endsection