@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <h1>Admin Dashboard</h1>
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <h2>{{ $stats['total_users'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Products</h5>
                    <h2>{{ $stats['total_products'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <h2>{{ $stats['total_orders'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Sales</h5>
                    <h2>${{ number_format($stats['total_sales'], 2) }}</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <h3>Quick Links</h3>
            <a href="{{ route('admin.products.index') }}" class="btn btn-primary">Manage Products</a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Manage Categories</a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-warning">Manage Orders</a>
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-info">Manage Coupons</a>
        </div>
    </div>
</div>
@endsection
