<?php

namespace App\Http\Controllers;

use App\Models\ShippingAddress;
use Illuminate\Http\Request;

class ShippingAddressController extends Controller
{
    public function index()
    {
        $addresses = ShippingAddress::where('user_id', auth()->id())->get();
        return view('shipping-addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('shipping-addresses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'postal_code' => 'required',
            'country' => 'required',
        ]);

        ShippingAddress::create([
            'user_id' => auth()->id(),
            ...$request->only(['name', 'phone', 'address', 'city', 'postal_code', 'country'])
        ]);

        return redirect()->route('shipping-addresses.index')->with('success', 'Address added successfully.');
    }

    public function show(ShippingAddress $shippingAddress)
    {
        $this->authorize('view', $shippingAddress);
        return view('shipping-addresses.show', compact('shippingAddress'));
    }

    public function edit(ShippingAddress $shippingAddress)
    {
        $this->authorize('update', $shippingAddress);
        return view('shipping-addresses.edit', compact('shippingAddress'));
    }

    public function update(Request $request, ShippingAddress $shippingAddress)
    {
        $this->authorize('update', $shippingAddress);

        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'postal_code' => 'required',
            'country' => 'required',
        ]);

        $shippingAddress->update($request->only(['name', 'phone', 'address', 'city', 'postal_code', 'country']));

        return redirect()->route('shipping-addresses.index')->with('success', 'Address updated successfully.');
    }

    public function destroy(ShippingAddress $shippingAddress)
    {
        $this->authorize('delete', $shippingAddress);
        $shippingAddress->delete();
        return redirect()->route('shipping-addresses.index')->with('success', 'Address deleted successfully.');
    }
}
