<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;


class CartController extends Controller
{
    // Show cart page
    public function index()
{
        $cart = Cart::where('user_id', auth()->id())->first();
        $cartItems = $cart ? $cart->items : collect();

        return view('cart.index', compact('cartItems'));
}

    // Add product to cart
    public function add(Request $request, Product $product)
    {
        $cart = Cart::firstOrCreate(
            ['user_id' => auth()->user()->id]
        );
    

    // Check if product already in cart
   
        $existingItem = CartItem::where('cart_id', $cart->id)
                                ->where('product_id', $product->id)
                                ->first();

        if ($existingItem) {
            // Already in cart → increase quantity
            $existingItem->increment('quantity');
        } else {
            // Not in cart → add new item
            CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $product->id,
                'quantity'   => 1,
                'price'      => $product->sellingPrice(),
            ]);
        
        }

        return redirect()->back()
                         ->with('success', 'Product added to cart!');
    }

    // Update cart item quantity
    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([    
            'quantity' => 'required|integer|min:1',
        ]);
        
        $cartItem->update([
            'quantity' => $request->quantity,
        ]);

        return redirect()->back()
                         ->with('success', 'Cart item updated!');
    
}

    // Remove item from cart
    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();

        return redirect()->back()
                         ->with('success', 'Cart item removed!');
    }
}