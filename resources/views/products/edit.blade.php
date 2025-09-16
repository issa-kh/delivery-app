@extends('layouts.app')
@section('title')
Edit product
@endsection
@section('content')
<div style="display: flex; justify-content: space-between; align-items: center;">
  <h1>Add product</h1>
  <a href="{{route('admin.products.index')}}" type="button" class="btn btn-secondary">products</a>
</div>
<form class="my-form" method="POST" action="{{route('admin.products.update',$product)}}" enctype="multipart/form-data">
  @csrf
  @method('PUT')
  <div class="form-group">
    <label for="name">Name:</label>
    <input type="text" name="name" class="form-control" id="name" value="{{old('name') ?? $product->name}}" placeholder="Enter product name">
    @error('name')
     <span class="text-danger">{{ $message }}</span>   
    @enderror
  </div>
  <div class="form-group">
    <label for="description">Description:</label>
    <textarea name="description" class="form-control" id="description">
      {{ old('description') ?? $product->description }}
    </textarea>
  </div>
  <div class="form-group">
    <label for="categories">Choose a category:</label>
<select class="form-control" id="categories" name="category_id">
    <option value="{{ null }}" >No category</option>
    @foreach ($categories as $category)
    <option value="{{ $category->id}}" @if($product->category != null ) @if($category->id == $product->category->id) selected @endif @endif>{{ $category->name}}</option>
        
    @endforeach
</select>
@error('category_id')
<span class="text-danger">{{ $message }}</span>
@enderror
  </div>
  <div class="form-group">
    <label for="price">Price:</label>
    <input type="text" name="price" class="form-control" id="price" value="{{old('price') ?? $product->price}}" placeholder="Enter product price">
    @error('price')
     <span class="text-danger">{{ $message }}</span>   
    @enderror
  </div>
  
  <div class="form-group">
      <label for="image">Image:</label>
      @if(!empty($product->image))
      <img src="{{asset($product->image)}}" style="width: 50px; height: 50px;" alt="">
      @endif
      <input type="file" name="image" class="form-control" id="image">
      @error('image')
          <span class="text-danger">{{ $message }}</span>
      @enderror
  </div>
  <div>
    <input type="submit" class="btn btn-primary" value="update">
  </div>
  
</form>
@endsection