<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product.images')
            ->where('user_id', auth()->id())
            ->get();

        return view(
            'front.cart.index',
            compact('carts')
        );
    }

    public function add(Product $product)
    {
        if ($product->stock <= 0) {

            return back()->with(
                'error',
                'Product Out Of Stock'
            );
        }

        $cart = Cart::where(
            'user_id',
            auth()->id()
        )
            ->where(
                'product_id',
                $product->id
            )
            ->first();

        if ($cart) {

            if (
                $cart->quantity >=
                $product->stock
            ) {

                return back()->with(
                    'error',
                    'Maximum Stock Reached'
                );
            }

            $cart->increment('quantity');

        } else {

            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => 1
            ]);
        }

        return back()->with(
            'success',
            'Product Added To Cart'
        );
    }

    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id != auth()->id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart->update([
            'quantity' => $request->quantity
        ]);

        return back()
            ->with(
                'success',
                'Cart Updated'
            );
    }

    public function remove(Cart $cart)
    {
        if ($cart->user_id != auth()->id()) {
            abort(403);
        }

        $cart->delete();

        return back()
            ->with(
                'success',
                'Item Removed'
            );
    }
}