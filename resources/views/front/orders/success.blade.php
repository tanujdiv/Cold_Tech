@extends('front.layouts.app')

@section('content')

    <div class="alert alert-success">

        <h3>

            Order Placed Successfully

        </h3>

        <hr>

        <p>

            Order Number:

            <strong>

                {{ $order->order_number }}

            </strong>

        </p>

        <p>

            Sub Total:

            ₹{{ number_format($order->grand_total, 2) }}

        </p>

        <p>

            Coupon:

            {{ $order->coupon_code ?? 'N/A' }}

        </p>

        <p>

            Discount:

            ₹{{ number_format($order->discount_amount, 2) }}

        </p>

        <hr>

        <h4>

            Final Amount Paid:

            ₹{{ number_format($order->final_amount, 2) }}

        </h4>

        <a href="{{ route('orders.show', $order) }}" class="btn btn-primary mt-3">

            View Order

        </a>

    </div>

@endsection