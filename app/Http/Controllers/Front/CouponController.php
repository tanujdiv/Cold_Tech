<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Cart;
use Carbon\Carbon;

class CouponController extends Controller
{
    public function apply()
    {
        $code = request('coupon_code');

        $coupon = Coupon::where(
            'code',
            $code
        )
            ->where(
                'status',
                1
            )
            ->first();

        if (!$coupon) {

            return back()->with(
                'error',
                'Invalid Coupon'
            );
        }

        if (
            $coupon->expiry_date &&
            Carbon::parse(
                $coupon->expiry_date
            )->isPast()
        ) {

            return back()->with(
                'error',
                'Coupon Expired'
            );
        }

        $cartTotal = Cart::where(
            'user_id',
            auth()->id()
        )
            ->with('product')
            ->get()
            ->sum(function ($cart) {

                return
                    $cart->product->price *
                    $cart->quantity;
            });

        if (
            $cartTotal <
            $coupon->minimum_amount
        ) {

            return back()->with(
                'error',
                'Minimum Order Amount ₹' .
                number_format(
                    $coupon->minimum_amount,
                    2
                )
            );
        }

        session()->put(
            'coupon_id',
            $coupon->id
        );

        return back()->with(
            'success',
            'Coupon Applied Successfully'
        );
    }

    public function remove()
    {
        session()->forget(
            'coupon_id'
        );

        return back()->with(
            'success',
            'Coupon Removed Successfully'
        );
    }
}