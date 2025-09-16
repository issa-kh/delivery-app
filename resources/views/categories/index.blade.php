@extends('layouts.app')

@section('title')
    Categories
@endsection

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h1>Categories</h1>
        <a href="{{ route('admin.categories.create') }}" type="button" class="btn btn-secondary">Add Category</a>
    </div>

    @if(session()->has('success'))
        <div class="alert alert-info">
            {{ session('success') }}
        </div>
    @endif
    @if(session()->has('success-update'))
        <div class="alert alert-success">
            {{ session('success-update') }}
        </div>
    @endif
    @if(session()->has('delete-message'))
        <div class="alert alert-danger">
            {{ session('delete-message') }}
        </div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Image</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <th scope="row">{{ $category->id }}</th>
                    <td>{{ $category->name }}</td>
                    <td><img style="width: 50px; height: 50px" src="{{ asset($category->image) }}" alt=""></td>
                    <td class="actions-container">
                        <a href="{{ route('admin.categories.show', $category->id) }}" class="btn btn-success">Show</a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <input type="submit" class="btn btn-danger" value="Delete">
                        </form>
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-primary">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection