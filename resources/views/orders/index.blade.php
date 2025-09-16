@extends('layouts.app')
@section('title')
Orders
@endsection
@section('content')
<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>Orders</h1>
    
</div>
@if ($orders->isEmpty())
    <h1>there is not any orders yet</h1>
@else
<div class="container">
    

    <!-- جدول الطلبات -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">user name</th>
                <th scope="col">time</th>
                <th scope="col">total</th>
                <th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->created_at }}</td>
                    <td>{{ $order->total }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-success">details</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<!-- JavaScript لتحديث الصفحة عند تغيير الفلتر -->
<script>
    function filterOrders() {
        const status = document.getElementById('status-filter').value;
        window.location.href = `?status=${status}`;
    }
</script>
@endsection