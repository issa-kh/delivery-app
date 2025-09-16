@extends('layouts.app')
@section('title')
Category
@endsection
@section('content')
<div class="category-container">
    <!-- رأس الفئة -->
    
    <div class="category-header">
        <img src={{asset($category->image)}} alt="صورة الفئة">
        <div>
        <h2>{{$category->name}}</h2><br>
        <p>{{$category->description}}</p>
        </div>
        <a style=" margin-left: auto;" href="{{route('admin.categories.index')}}" class="btn btn-secondary">categories</a>
    </div>
    

    @if($category->products->isEmpty())
    <h1>there is not any products</h1>
    @endif
    @foreach ($category->products as $product)
    <div class="product-list">
        <div class="product-item">
            <img  src={{ asset($product->image) }}  alt="">
            <h3> {{$product->name}} </h3>
            <p> {{$product->price}}$ </p>
        </div>
    @endforeach
    
    </div>
</div>
@endsection