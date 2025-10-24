<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    // 🧺 Show Cart Page
    public function index(Request $request)
    {
        $cart = session()->get('cart', []);
        return view('pages.cart', compact('cart'));
    }

    // ➕ Add Item to Cart
    public function add(Request $request)
    {
        $id = $request->input('slug');
        $name = $request->input('name');
        $price = $request->input('price');
        $image = $request->input('image');

        $cart = session()->get('cart', []);

        // If item exists, increase quantity
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name' => $name,
                'price' => $price,
                'image' => $image,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);
        return back()->with('success', "$name added to cart!");
    }

    // ❌ Remove Item
    public function remove(Request $request)
    {
        $id = $request->input('slug');
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', "Item removed from cart!");
    }
    public function update(Request $request)
{
    $cart = session()->get('cart', []);
    $slug = $request->slug;

    if(isset($cart[$slug])) {
        if($request->action == 'increase') {
            $cart[$slug]['quantity']++;
        } elseif($request->action == 'decrease' && $cart[$slug]['quantity'] > 1) {
            $cart[$slug]['quantity']--;
        }
    }

    session()->put('cart', $cart);
    return redirect()->back()->with('success', 'Cart updated successfully!');
}


    // ✅ Checkout (for demo)
    public function checkout()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Thank you! Your order has been placed.');
    }
}
