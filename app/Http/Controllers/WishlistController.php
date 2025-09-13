<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::where('user_id', auth()->id())->with('product')->get();
        return view('wishlist', compact('wishlists'));
    }

    public function add(Request $request, $product_id)
    {
        $product = Product::findOrFail($product_id);
        Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $product_id,
        ]);
        return redirect()->back()->with('success', 'Product added to wishlist!');
    }

    public function remove($product_id)
    {
        Wishlist::where('user_id', auth()->id())->where('product_id', $product_id)->delete();
        return redirect()->back()->with('success', 'Product removed from wishlist!');
    }
}
