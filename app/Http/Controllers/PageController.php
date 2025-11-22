<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    // Home Page
    public function home()
    {
        $featured = Product::where('featured', 1)->take(3)->get();
        return view('pages.home', compact('featured'));
    }

    // Menu Page
    public function menu()
    {
        $flavors = Product::all();
        return view('pages.menu', compact('flavors'));
    }

    // Product Details Page
    public function product($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        return view('pages.product', compact('product'));
    }

    // About Page
    public function about()
    {
        return view('pages.about');
    }

    // Contact Page
    public function contact()
    {
        return view('pages.contact');
    }
}
