@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container">
    <h1>Checkout</h1>
    <div class="row">
        <div class="col-md-8">
            <h3>Shipping Address</h3>
            <form method="POST" action="{{ route('checkout.placeOrder') }}">
                @csrf
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea name="address" id="address" class="form-control" required></textarea>
                </div>
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" name="city" id="city" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="postal_code">Postal Code</label>
                    <input type="text" name="postal_code" id="postal_code" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" name="country" id="country" class="form-control" required>
                </div>
                <h3>Payment Method</h3>
                <p>Cash on Delivery</p>
                <button type="submit" class="btn btn-success">Place Order</button>
            </form>
        </div>
        <div class="col-md-4">
            <h3>Order Summary</h3>
            @php $cart = session('cart', []); $total = 0; @endphp
            @foreach($cart as $item)
                <p>{{ $item['name'] }} x {{ $item['quantity'] }} = ${{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                @php $total += $item['price'] * $item['quantity']; @endphp
            @endforeach
            <h4>Total: ${{ number_format($total, 2) }}</h4>
        </div>
    </div>
</div>
@endsection
