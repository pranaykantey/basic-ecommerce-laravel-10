<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\ShippingAddress;
use Illuminate\Http\Request;

/**
 * Checkout Controller
 *
 * Handles the checkout process, including order placement,
 * coupon application, and shipping address management.
 */
class CheckoutController extends Controller
{
    /**
     * Place an order from the shopping cart.
     *
     * Processes the cart items, applies coupons if available,
     * creates order and order items, updates product stock,
     * and redirects to order confirmation page.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Cart is empty!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Apply coupon discount if present
        $coupon = session()->get('coupon');
        if ($coupon) {
            $total = $coupon->applyDiscount($total);
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => $total,
            'payment_status' => 'pending', // COD
            'shipping_address_id' => $request->input('shipping_address_id'),
        ]);

        foreach ($cart as $product_id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product_id,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);

            $product = Product::find($product_id);
            $product->decrement('stock', $item['quantity']);
        }

        session()->forget('cart');
        session()->forget('coupon'); // Clear coupon after use
        return redirect()->route('orders.show', $order->id)->with('success', 'Order placed successfully!');
    }
}
