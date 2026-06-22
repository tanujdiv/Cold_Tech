<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with(
            'product.images'
        )
            ->where(
                'user_id',
                auth()->id()
            )
            ->latest()
            ->get();

        return view(
            'front.wishlist.index',
            compact('wishlists')
        );
    }

    public function add(Product $product)
    {
        Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $product->id
        ]);

        return back()->with(
            'success',
            'Added To Wishlist'
        );
    }

    public function remove(Wishlist $wishlist)
    {
        if (
            $wishlist->user_id
            != auth()->id()
        ) {
            abort(403);
        }

        $wishlist->delete();

        return back()->with(
            'success',
            'Removed'
        );
    }
}