@extends('layouts.app')
@section('title')
Edit advertistement
@endsection
@section('content')
<div style="display: flex; justify-content: space-between; align-items: center;">
  <h1>Edit Advertisement</h1>
  <a href="{{route('admin.advertisements.index')}}" type="button" class="btn btn-secondary">advertisements</a>
</div>
<form class="my-form" method="POST" action="{{route('admin.advertisements.update',$advertisement)}}" enctype="multipart/form-data">
  @csrf
  @method('PUT') 
  <div class="form-group">
    <label for="name">Name:</label>
    <input type="text" name="name" class="form-control" id="name" value="{{old('name') ?? $advertisement->name}}" placeholder="Enter advertistement name">
    @error('name')
     <span class="text-danger">{{ $message }}</span>   
    @enderror
  </div>

  <div class="form-group">
    <label for="description">description:</label>
    <textarea type="text" name="description" class="form-control" id="description">
    {{old('description') ?? $advertisement->description}}
    </textarea>
    @error('name')
     <span class="text-danger">{{ $message }}</span>   
    @enderror
  </div>
  
  <div class="form-group">
      <label for="image">Image:</label>
      @if(!empty($advertisement->image))
      <img src="{{asset($advertisement->image)}}" style="width: 50px; height: 50px;" alt="">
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