@extends('layouts.app')
@section('title')
Products
@endsection
@section('content')
<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>Products</h1>
    <a href="{{route('admin.products.create')}}" type="button" class="btn btn-secondary">add product</a>
</div>
@if(session()->has('success'))
<div class="alert alert-info">
  {{session('success')}}
</div>
@endif
@if(session()->has('success-update'))
<div class="alert alert-success">
  {{session('success-update')}}
</div>
@endif
@if(session()->has('delete-message'))
<div class="alert alert-danger">
  {{session('delete-message')}}
</div>
@endif


    <table class="table table-striped">
        <thead>
          <tr>
            <th scope="col">id</th>
            <th scope="col">name</th>
            <th scope="col">Evaluation</th>
            <th scope="col">image</th>
            <th scope="col">category</th>
            <th scope="col">price</th>
            <th scope="col">sales</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
          <tr>
            <th scope="row">{{ $product->id }}</th>
            <td>{{ $product->name }}</td>
            <td>
    
    @for ($i = 0; $i <= 4; $i++)
        @if ($i < $product->evaluation)
            <i class="fas fa-star text-warning"></i> <!-- نجمة ممتلئة -->
        @else
            <i class="far fa-star text-warning"></i> <!-- نجمة فارغة -->
        @endif
    @endfor
</td>
            <td><img style = "width : 50px; height : 50px" src="{{ asset($product->image) }}" alt="" ></td>
            <td>{{ $product->category->name ?? 'No category' }}</td>
            <td>{{ $product->price }}$</td>
            <td>{{ $product->sales}}</td>
            <td class="actions-container">
            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <input type="submit" class="btn btn-danger" value="Delete">
                        </form>
              <a href="{{route('admin.products.edit',$product)}}" class="btn btn-primary" >edit</a>
              <br>
              
            </td>
            
          </tr>
          @endforeach
        </tbody>
    </table>
    
@endsection