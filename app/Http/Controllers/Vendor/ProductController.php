<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Show vendor's own products only
    public function index()
    {
        $products = Product::where('vendor_id', auth()->user()->id)
                           ->with('category')
                           ->latest()
                           ->get();
        // where vendor_id = logged in vendor
        // with category → load category name
        // latest → newest first

        return view('vendor.products.index', compact('products'));
    }

    // Show create form
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        // only active categories shown to vendor

        return view('vendor.products.create', compact('categories'));
    }

    // Save new product
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|max:255',
            'description' => 'nullable',
            'price'       => 'required|numeric|min:0',
            'sale_price'  => 'nullable|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                                 ->store('products', 'public');
        }

        Product::create([
            'vendor_id'   => auth()->user()->id,
            // automatically assign logged in vendor!
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'slug' => Str::slug($request->name) . '-' . auth()->user()->id,
            'description' => $request->description,
            'price'       => $request->price,
            'sale_price'  => $request->sale_price,
            'stock'       => $request->stock,
            'is_active'   => $request->has('is_active'),
            'is_featured' => false,
        ]);

        return redirect()->route('vendor.products.index')
                         ->with('success', 'Product added successfully!');
    }

    // Show single product
    public function show(Product $product)
    {
        // Security check → vendor can only see OWN products
        if ($product->vendor_id !== auth()->user()->id) {
            abort(403, 'This is not your product!');
        }

        return view('vendor.products.show', compact('product'));
    }

    // Show edit form
    public function edit(Product $product)
    {
        // Security check
        if ($product->vendor_id !== auth()->user()->id) {
            abort(403, 'This is not your product!');
        }

        $categories = Category::where('is_active', true)->get();

        return view('vendor.products.edit', compact('product', 'categories'));
    }

    // Update product
    public function update(Request $request, Product $product)
    {
        // Security check
        if ($product->vendor_id !== auth()->user()->id) {
            abort(403, 'This is not your product!');
        }

        $request->validate([
            'name'        => 'required|max:255',
            'description' => 'nullable',
            'price'       => 'required|numeric|min:0',
            'sale_price'  => 'nullable|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                                 ->store('products', 'public');
        }

        $product->update([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'slug'        => Str::slug($request->name) . '-' . auth()->user()->id,
            'description' => $request->description,
            'price'       => $request->price,
            'sale_price'  => $request->sale_price,
            'stock'       => $request->stock,
            'is_active'   => $request->has('is_active'),
            'image'       => $imagePath,
        ]);

        return redirect()->route('vendor.products.index')
                         ->with('success', 'Product updated successfully!');
    }

    // Delete product
    public function destroy(Product $product)
    {
        // Security check
        if ($product->vendor_id !== auth()->user()->id) {
            abort(403, 'This is not your product!');
        }

        $product->delete();

        return redirect()->route('vendor.products.index')
                         ->with('success', 'Product deleted successfully!');
    }
}