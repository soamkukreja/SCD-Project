<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    private function flavors()
    {
        return [
            [
                'slug' => 'vanilla-bean',
                'name' => 'Vanilla Bean',
                'image' => asset('images/flavor1.jpg'),
                'price' => '500',
                'description' => 'Classic and creamy vanilla made with real vanilla pods.',
                'ingredients' => ['Milk', 'Cream', 'Sugar', 'Vanilla pods']
            ],
            [
                'slug' => 'chocolate-fudge',
                'name' => 'Chocolate Fudge',
                'image' => asset('images/flavor2.jpg'),
                'price' => '1000',
                'description' => 'Rich chocolate ice cream with fudge swirls and chunks.',
                'ingredients' => ['Milk', 'Cocoa', 'Sugar', 'Fudge swirls']
            ],
            [
                'slug' => 'strawberry-swirl',
                'name' => 'Strawberry Swirl',
                'image' => asset('images/flavor3.jpg'),
                'price' => '1300',
                'description' => 'Fresh strawberries folded into creamy delight.',
                'ingredients' => ['Milk', 'Strawberries', 'Sugar', 'Cream']
            ],
            [
                'slug' => 'mint-chocolate',
                'name' => 'Mint Chocolate',
                'image' => asset('images/flavor4.jpg'),
                'price' => '1500',
                'description' => 'Refreshing mint with chocolate chips for crunch.',
                'ingredients' => ['Milk', 'Mint', 'Chocolate chips', 'Sugar']
            ],
            [
                'slug' => 'mango-delight',
                'name' => 'Mango Delight',
                'image' => asset('images/flavor5.jpg'),
                'price' => '1888',
                'description' => 'Tropical mango puree blended with creamy yogurt.',
                'ingredients' => ['Milk', 'Mango puree', 'Sugar', 'Cream']
            ],
            [
                'slug' => 'cookies-and-cream',
                'name' => 'Cookies & Cream',
                'image' => asset('images/flavor6.jpg'),
                'price' => '1000',
                'description' => 'Creamy base loaded with crushed chocolate cookies.',
                'ingredients' => ['Milk', 'Cream', 'Crushed cookies', 'Sugar']
            ],
        ];
    }

    // 🏠 Home Page
    public function home()
    {
        $featured = array_slice($this->flavors(), 0, 3);
        return view('pages.home', compact('featured'));
    }

    // 🍨 Menu Page
    public function menu()
    {
        $flavors = $this->flavors();
        return view('pages.menu', compact('flavors'));
    }

    // 🍦 Product Details Page
    public function product($slug)
    {
        $flavors = $this->flavors();
        $product = collect($flavors)->firstWhere('slug', $slug);

        if (!$product) {
            abort(404);
        }

        return view('pages.product', compact('product'));
    }

    // ❤️ About Page
    public function about()
    {
        return view('pages.about');
    }

    // 📞 Contact Page
    public function contact()
    {
        return view('pages.contact');
    }
}
