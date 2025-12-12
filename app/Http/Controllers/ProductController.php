<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;   // ⬅️ ADDED
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // -------------------------
    // Admin Panel Methods
    // -------------------------

    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'description' => 'nullable|string',
            'category'    => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $input = $request->only(['name', 'price', 'stock', 'description', 'category']);
        $input['featured'] = $request->has('featured');
        $input['slug'] = Str::slug($request->name) . '-' . time();

        if ($image = $request->file('image')) {
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $safeName = Str::slug($originalName);
            $fileName = time() . '_' . $safeName . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $fileName);
            $input['image'] = 'images/' . $fileName;
        }

        Product::create($input);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product created successfully.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'description' => 'nullable|string',
            'category'    => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $input = $request->only(['name', 'price', 'stock', 'description', 'category']);
        $input['featured'] = $request->has('featured');

        if ($product->name !== $request->name) {
            $input['slug'] = Str::slug($request->name) . '-' . time();
        }

        if ($image = $request->file('image')) {
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $safeName = Str::slug($originalName);
            $fileName = time() . '_' . $safeName . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $fileName);
            $input['image'] = 'images/' . $fileName;
        }

        $product->update($input);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        $product->delete();

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product deleted successfully.');
    }

    // -------------------------
    // Frontend Menu Methods
    // -------------------------

    public function allProducts()
    {
        $flavors = Product::all();
        $categories = Category::all();  // ⬅️ ADDED

        return view('pages.menu', compact('flavors', 'categories'));
    }

    public function categoryProducts($category)
    {
        $flavors = Product::where('category', $category)->get();
        $categories = Category::all();  // ⬅️ ADDED

        return view('pages.menu', compact('flavors', 'categories', 'category'));
    }

    // -------------------------
    // AJAX Search
    // -------------------------
    public function search(Request $request)
    {
        $query = $request->query('query');

        $results = Product::where('name', 'LIKE', "%$query%")
                          ->orWhere('category', 'LIKE', "%$query%")
                          ->get();

        return response()->json($results);
    }
}
