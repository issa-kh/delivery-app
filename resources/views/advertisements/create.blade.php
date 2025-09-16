@extends('layouts.app')
@section('title')
Add advertisement
@endsection
@section('content')
<div style="display: flex; justify-content: space-between; align-items: center;">
  <h1>Add Advertisement</h1>
  <a href="{{route('admin.advertisements.index')}}" type="button" class="btn btn-secondary">categories</a>
</div>
<form class="my-form" method="POST" action="{{route('admin.advertisements.store')}}" enctype="multipart/form-data">
  @csrf
  <div class="form-group">
    <label for="name">Name:</label>
    <input type="text" name="name" class="form-control" id="name" value="{{old('name')}}" placeholder="Enter advertisement name">
    @error('name')
     <span class="text-danger">{{ $message }}</span>   
    @enderror
  </div>
  <div class="form-group">
    <label for="description">Description :</label>
    <textarea name="description" class="form-control" id="descriptioin">
    {{old('description')}}
    </textarea>
    @error('description')
     <span class="text-danger">{{ $message }}</span>   
    @enderror
  </div>
  
  <div class="form-group">
      <label for="image">Image:</label>
      <input type="file" name="image" class="form-control" id="image">
      @error('image')
          <span class="text-danger">{{ $message }}</span>
      @enderror
  </div>
  <div>
    <input type="submit" class="btn btn-primary" value="save">
  </div>
  
</form>
@endsection