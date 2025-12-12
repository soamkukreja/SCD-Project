<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;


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
    // 1️⃣ Validate the form input
    $request->validate([
        'name'    => 'required|string|max:100',
        'email'   => 'required|email',
        'phone'   => 'required|string|max:20',
        'address' => 'required|string|max:255',
    ]);

    // 2️⃣ Get cart from session
    $cart = session()->get('cart', []);
    if (empty($cart)) {
        return back()->with('error', 'Your cart is empty!');
    }

    // 3️⃣ Calculate total price
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // 4️⃣ Save order to database
    $order = Order::create([
        'customer_name'    => $request->name,
        'customer_phone'   => $request->phone,
        'customer_address' => $request->address,
        'total_price'      => $total,
        'status'           => 'pending',
    ]);

    // 5️⃣ Clear cart after saving
    session()->forget('cart');

    // 6️⃣ Redirect with success message
    return redirect()->route('cart.index')->with('success', '🎉 Order placed successfully!');
}

}
