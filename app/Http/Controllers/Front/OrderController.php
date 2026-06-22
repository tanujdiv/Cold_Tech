<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Tax;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Razorpay\Api\Api;

class OrderController extends Controller
{


    public function index()
    {
        $orders = Order::where(
            'user_id',
            auth()->id()
        )
            ->latest()
            ->paginate(8);

        return view(
            'front.orders.index',
            compact('orders')
        );
    }

    public function show(Order $order)
    {
        if (
            $order->user_id != auth()->id()
        ) {
            abort(403);
        }

        $order->load(
            'items.product'
        );

        return view(
            'front.orders.show',
            compact('order')
        );
    }
    public function checkout()
    {
        $coupons = Coupon::all();

        $carts = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($carts->count() == 0) {
            return redirect()->route('cart.index');
        }

        $subtotal = 0;
        $originalTotal = 0;

        foreach ($carts as $cart) {
            $product = $cart->product;

            $originalPrice = $product->price;
            $finalPrice = ($product->sale_price && $product->sale_price < $product->price)
                ? $product->sale_price
                : $product->price;

            $originalTotal += $originalPrice * $cart->quantity;
            $subtotal += $finalPrice * $cart->quantity;
        }

        $totalSavings = $originalTotal - $subtotal;
        $discount = 0;

        if (session()->has('coupon_id')) {
            $coupon = Coupon::find(session('coupon_id'));

            if ($coupon) {
                if ($coupon->type == 'percentage') {
                    $discount = ($subtotal * $coupon->value) / 100;
                } else {
                    $discount = $coupon->value;
                }
            }
        }

        $grandTotal = $subtotal - $discount;

        $taxes = Tax::where('status', 1)->get();
        $taxTotal = 0;

        foreach ($taxes as $tax) {
            if ($tax->type == 'percentage') {
                $taxTotal += ($grandTotal * $tax->value) / 100;
            } else {
                $taxTotal += $tax->value;
            }
        }

        $grandTotal += $taxTotal;

        return view('front.orders.checkout', compact(
            'carts',
            'subtotal',
            'originalTotal',
            'totalSavings',
            'discount',
            'taxes',
            'taxTotal',
            'grandTotal',
            'coupons'
        ));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'customer_email' => 'required|email',
            'customer_phone' => 'required',
            'shipping_address' => 'required',
            'payment_method' => 'required|in:cod,razorpay',
        ]);

        $carts = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($carts->count() == 0) {
            return redirect()->route('cart.index');
        }

        DB::beginTransaction();

        try {
            $grandTotal = 0;
            $discount = 0;
            $couponCode = null;

            foreach ($carts as $cart) {
                if ($cart->quantity > $cart->product->stock) {
                    DB::rollBack();
                    return back()->with(
                        'error',
                        $cart->product->name . ' stock not available'
                    );
                }

                $productPrice = ($cart->product->sale_price && $cart->product->sale_price < $cart->product->price)
                    ? $cart->product->sale_price
                    : $cart->product->price;

                $grandTotal += $productPrice * $cart->quantity;
            }

            if (session()->has('coupon_id')) {
                $coupon = Coupon::find(session('coupon_id'));

                if ($coupon) {
                    $couponCode = $coupon->code;

                    if ($coupon->type == 'percentage') {
                        $discount = ($grandTotal * $coupon->value) / 100;
                    } else {
                        $discount = $coupon->value;
                    }
                }
            }

            $taxes = Tax::where('status', 1)->get();
            $taxTotal = 0;

            foreach ($taxes as $tax) {
                if ($tax->type == 'percentage') {
                    $taxTotal += (($grandTotal - $discount) * $tax->value) / 100;
                } else {
                    $taxTotal += $tax->value;
                }
            }

            $finalAmount = ($grandTotal - $discount) + $taxTotal;

            if ($finalAmount < 0) {
                $finalAmount = 0;
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method == 'cod' ? 'pending' : 'paid',
                'order_number' => 'CT-' . strtoupper(uniqid()),

                'grand_total' => $grandTotal,   // ORIGINAL TOTAL
                'coupon_code' => $couponCode,
                'discount_amount' => $discount,
                'final_amount' => $finalAmount, // FINAL PAYABLE

                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'status' => 'pending'
            ]);

            foreach ($carts as $cart) {

                $productPrice = ($cart->product->sale_price && $cart->product->sale_price < $cart->product->price)
                    ? $cart->product->sale_price
                    : $cart->product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cart->product_id,
                    'quantity' => $cart->quantity,
                    'price' => $productPrice,
                    'total' => $productPrice * $cart->quantity
                ]);

                $cart->product->decrement('stock', $cart->quantity);
                $cart->product->increment('sold_count', $cart->quantity);
            }

            Cart::where('user_id', auth()->id())->delete();
            session()->forget('coupon_id');

            DB::commit();

            return redirect()->route('orders.success', $order);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function success(Order $order)
    {
        if (
            $order->user_id != auth()->id()
        ) {
            abort(403);
        }

        return view(
            'front.orders.success',
            compact('order')
        );
    }

    public function invoice(Order $order)
    {
        if ($order->user_id != auth()->id()) {
            abort(403);
        }

        $order->load('items.product');

        $pdf = Pdf::loadView(
            'front.orders.invoice',
            compact('order')
        );

        return $pdf->download(
            'invoice-' .
                $order->order_number .
                '.pdf'
        );
    }

    public function razorpayPayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        $amount = (int) round($request->amount * 100);

        $razorpayOrder = $api->order->create([
            'receipt' => 'order_' . rand(1000, 9999),
            'amount' => $amount,
            'currency' => 'INR'
        ]);

        return response()->json([
            'id' => $razorpayOrder['id'],
            'amount' => $amount
        ]);
    }
}
