@extends('layouts.app')

@section('title', 'Wishlist')

@section('content')
<div class="container">
    <h1>My Wishlist</h1>
    @if($wishlists->isEmpty())
        <p>Your wishlist is empty.</p>
    @else
        <div class="row">
            @foreach($wishlists as $wishlist)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="{{ $wishlist->product->image }}" class="card-img-top" alt="{{ $wishlist->product->name }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $wishlist->product->name }}</h5>
                        <p class="card-text">{{ Str::limit($wishlist->product->description, 100) }}</p>
                        <p class="card-text"><strong>${{ number_format($wishlist->product->price, 2) }}</strong></p>
                        <a href="{{ route('products.show', $wishlist->product) }}" class="btn btn-primary">View</a>
                        <form method="POST" action="{{ route('wishlist.remove', $wishlist->product_id) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
