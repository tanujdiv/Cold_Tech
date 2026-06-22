<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(
        Request $request,
        Product $product
    ) {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|max:1000'
        ]);

        $hasPurchased = OrderItem::where(
            'product_id',
            $product->id
        )
            ->whereHas('order', function ($query) {

                $query->where(
                    'user_id',
                    auth()->id()
                )
                    ->where(
                        'status',
                        'delivered'
                    );

            })
            ->exists();

        if (!$hasPurchased) {

            return back()->with(
                'error',
                'You can review this product only after delivery.'
            );
        }

        $alreadyReviewed = Review::where(
            'user_id',
            auth()->id()
        )
            ->where(
                'product_id',
                $product->id
            )
            ->exists();

        if ($alreadyReviewed) {

            return back()->with(
                'error',
                'You already reviewed this product.'
            );
        }

        Review::create([

            'user_id' => auth()->id(),

            'product_id' => $product->id,

            'rating' => $request->rating,

            'review' => $request->review

        ]);

        return back()->with(
            'success',
            'Review Added Successfully'
        );
    }

    public function destroy(
        Review $review
    ) {
        if (
            $review->user_id != auth()->id()
        ) {
            abort(403);
        }

        $review->delete();

        return back()->with(
            'success',
            'Review Deleted Successfully'
        );
    }
}