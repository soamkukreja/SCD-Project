<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    // 🛒 Show Cart Page
    public function index(Request $request)
    {
        $cart = session()->get('cart', []);
        return view('pages.cart', compact('cart'));
    }

    // ➕ Add Item to Cart (with quantity support)
    public function add(Request $request)
    {
        $id = $request->input('slug');
        $name = $request->input('name');
        $price = $request->input('price');
        $image = $request->input('image');
        $quantity = $request->input('quantity', 1); // Default 1 if not provided

        $cart = session()->get('cart', []);

        // If item already exists, update its quantity
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'name' => $name,
                'price' => $price,
                'image' => $image,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);
        return back()->with('success', "$name added to cart!");
    }

    // ✏️ Update Item Quantity (from detail or cart page)
    public function update(Request $request)
    {
        $cart = session()->get('cart', []);
        $slug = $request->slug;

        if (isset($cart[$slug])) {
            // Update to a specific quantity (e.g., from product page)
            if ($request->has('quantity')) {
                $cart[$slug]['quantity'] = max(1, (int) $request->quantity); // prevent zero or negative
            } 
            // Or handle button actions (increase/decrease)
            elseif ($request->action == 'increase') {
                $cart[$slug]['quantity']++;
            } elseif ($request->action == 'decrease' && $cart[$slug]['quantity'] > 1) {
                $cart[$slug]['quantity']--;
            }

            session()->put('cart', $cart);
            return back()->with('success', 'Cart updated successfully!');
        }

        return back()->with('error', 'Item not found in cart!');
    }

    // ❌ Remove Item from Cart
    public function remove(Request $request)
    {
        $id = $request->input('slug');
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Item removed from cart!');
    }

    // 💳 Checkout Page (Save user info + clear cart)
    public function checkout(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
        ]);

        // (Optional) You can store the order in the database here.

        session()->forget('cart'); // Empty the cart after checkout

        return redirect()->route('cart.index')->with('success', '🎉 Thank you for your order! We will contact you soon.');
    }
}
