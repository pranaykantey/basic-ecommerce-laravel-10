<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Order #{{ $order->id }}</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-medium text-gray-900">Order Information</h4>
                            <p class="text-sm text-gray-600">Status: {{ ucfirst($order->status) }}</p>
                            <p class="text-sm text-gray-600">Payment Status: {{ ucfirst($order->payment_status) }}</p>
                            <p class="text-sm text-gray-600">Total Price: ${{ number_format($order->total_price, 2) }}</p>
                            <p class="text-sm text-gray-600">Created At: {{ $order->created_at->format('M d, Y H:i') }}</p>
                        </div>

                        @if($order->shippingAddress)
                        <div>
                            <h4 class="font-medium text-gray-900">Shipping Address</h4>
                            <p class="text-sm text-gray-600">{{ $order->shippingAddress->name }}</p>
                            <p class="text-sm text-gray-600">{{ $order->shippingAddress->address }}</p>
                            <p class="text-sm text-gray-600">{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->postal_code }}</p>
                            <p class="text-sm text-gray-600">{{ $order->shippingAddress->country }}</p>
                            <p class="text-sm text-gray-600">{{ $order->shippingAddress->phone }}</p>
                        </div>
                        @endif
                    </div>

                    <div class="mt-6">
                        <h4 class="font-medium text-gray-900 mb-4">Order Items</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($order->orderItems as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->product->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->quantity }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ number_format($item->price, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('orders.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Back to Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
