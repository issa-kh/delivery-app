@extends('layouts.app')
@section('title')
Users
@endsection
@section('content')
<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>Users</h1>
    
</div>
@if($users->isEmpty())
    <h1>there is not any users until now !</h1>
    @else
    <table class="table table-striped">
        <thead>
          <tr>
            <th scope="col">id</th>
            <th scope="col">name</th>
            <th scope="col">email</th>
            <th scope="col">orders</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
          <tr>
            <th scope="row">{{ $user->id }}</th>
            <td>{{ $user->name }}</td>
            <td>{{$user->email}}</td>
            <td>
              {{$user->orders->count()}}
              
            </td>
          </tr>
          @endforeach
        </tbody>
    </table>
    
    @endif
@endsection