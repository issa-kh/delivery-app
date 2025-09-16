@extends('layouts.app')

@section('title')
    {{ $restaurant ? 'Edit Restaurant Information' : 'Add Restaurant Information' }}
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>{{ $restaurant ? 'Edit Restaurant Information' : 'Add Restaurant Information' }}</h1>
    <!-- You can add a back button here if needed -->
</div>

<form class="my-form" method="POST" action="{{ route('admin.restaurants.storeOrUpdate') }}" enctype="multipart/form-data">
    @csrf

    <!-- Name -->
    <div class="form-group">
        <label for="name">Restaurant Name:</label>
        <input type="text" name="name" class="form-control" id="name" value="{{ old('name', $restaurant->name ?? '') }}" placeholder="Enter restaurant name" required>
        @error('name')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <!-- Description -->
    <div class="form-group">
        <label for="description">Description:</label>
        <textarea name="description" class="form-control" id="description" placeholder="Enter restaurant description">{{ old('description', $restaurant->description ?? '') }}</textarea>
        @error('description')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <!-- Phone Number -->
    <div class="form-group">
        <label for="phone_number">Phone Number:</label>
        <input type="text" name="phone_number" class="form-control" id="phone_number" value="{{ old('phone_number', $restaurant->phone_number ?? '') }}" placeholder="Enter phone number" required>
        @error('phone_number')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <!-- Country -->
    <div class="form-group">
        <label for="country">Country:</label>
        <input type="text" name="country" class="form-control" id="country" value="{{ old('country', $restaurant->country ?? '') }}" placeholder="Enter country" required>
        @error('country')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <!-- City -->
    <div class="form-group">
        <label for="city">City:</label>
        <input type="text" name="city" class="form-control" id="city" value="{{ old('city', $restaurant->city ?? '') }}" placeholder="Enter city" required>
        @error('city')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <!-- Street -->
    <div class="form-group">
        <label for="street">Street:</label>
        <input type="text" name="street" class="form-control" id="street" value="{{ old('street', $restaurant->street ?? '') }}" placeholder="Enter street" required>
        @error('street')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <!-- Zipcode -->
    <div class="form-group">
        <label for="zipcode">Zipcode (Optional):</label>
        <input type="text" name="zipcode" class="form-control" id="zipcode" value="{{ old('zipcode', $restaurant->zipcode ?? '') }}" placeholder="Enter zipcode">
        @error('zipcode')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <!-- Facebook Link -->
    <div class="form-group">
        <label for="facebook_link">Facebook Link (Optional):</label>
        <input type="url" name="facebook_link" class="form-control" id="facebook_link" value="{{ old('facebook_link', $restaurant->facebook_link ?? '') }}" placeholder="Enter Facebook link">
        @error('facebook_link')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <!-- WhatsApp Link -->
    <div class="form-group">
        <label for="whatsapp_link">WhatsApp Link (Optional):</label>
        <input type="url" name="whatsapp_link" class="form-control" id="whatsapp_link" value="{{ old('whatsapp_link', $restaurant->whatsapp_link ?? '') }}" placeholder="Enter WhatsApp link">
        @error('whatsapp_link')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <!-- Instagram Link -->
    <div class="form-group">
        <label for="instagram_link">Instagram Link (Optional):</label>
        <input type="url" name="instagram_link" class="form-control" id="instagram_link" value="{{ old('instagram_link', $restaurant->instagram_link ?? '') }}" placeholder="Enter Instagram link">
        @error('instagram_link')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <!-- Logo -->
    <div class="form-group">
        <label for="logo">Logo:</label>
        <input type="file" name="logo" class="form-control" id="logo">
        @if($restaurant && $restaurant->logo)
            <p>Current Logo: <img src="{{ asset($restaurant->logo) }}" alt="Logo" style="max-width: 100px;"></p>
        @endif
        @error('logo')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <!-- Image -->
    <div class="form-group">
        <label for="image">Image:</label>
        <input type="file" name="image" class="form-control" id="image">
        @if($restaurant && $restaurant->image)
            <p>Current Image: <img src="{{ asset($restaurant->image) }}" alt="Image" style="max-width: 100px;"></p>
        @endif
        @error('image')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <!-- Save Button -->
    <div>
        <input type="submit" class="btn btn-primary" value="Save">
    </div>
</form>
@endsection