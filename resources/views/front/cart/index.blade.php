@extends('front.layouts.app')

@section('content')
    <style>
        .cart-header {
            background: linear-gradient(135deg, #0f172a, #2563eb);
            color: white;
            padding: 35px;
            border-radius: 24px;
            margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, .15);
        }

        .cart-card {
            background: rgba(255, 255, 255, .8);
            backdrop-filter: blur(16px);
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, .08);
        }

        .cart-table {
            min-width: 900px;
            margin-bottom: 0;
        }

        .cart-table thead th {
            background: #f1f5f9;
            padding: 16px;
            border: none;
            white-space: nowrap;
        }

        .cart-table tbody td {
            vertical-align: middle;
            padding: 18px 14px;
        }

        .cart-img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .08);
        }

        .qty-input {
            border-radius: 12px;
            min-height: 44px;
        }

        .btn-update {
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
        }

        .btn-remove {
            border-radius: 12px;
        }

        .price-old {
            color: #ef4444;
            text-decoration: line-through;
            font-size: 13px;
        }

        .price-new {
            color: #16a34a;
            font-weight: 700;
            font-size: 18px;
        }

        .checkout-box {
            margin-top: 25px;
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .06);
        }

        .checkout-btn {
            padding: 14px 24px;
            border-radius: 14px;
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            color: white;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }

        .checkout-btn:hover {
            color: white;
        }

        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
            font-size: 20px;
            font-weight: 500;
        }

        @media (max-width:768px) {
            .cart-header {
                padding: 25px;
                text-align: center;
            }

            .cart-card {
                padding: 15px;
            }

            .checkout-box {
                text-align: center !important;
            }
        }
    </style>

    <div class="cart-header">
        <h2 class="mb-2 fw-bold">My Cart</h2>
        <p class="mb-0 opacity-75">Review your selected products</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success rounded-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="cart-card">
        <div class="table-responsive">
            <table class="table cart-table align-middle">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $grandTotal = 0;
                    @endphp

                    @forelse($carts as $cart)
                        @php
                            $unitPrice =
                                $cart->product->sale_price && $cart->product->sale_price < $cart->product->price
                                    ? $cart->product->sale_price
                                    : $cart->product->price;

                            $total = $unitPrice * $cart->quantity;
                            $grandTotal += $total;
                        @endphp

                        <tr>
                            <td>
                                @if ($cart->product->images->count())
                                    <img src="{{ asset('storage/products/' . $cart->product->images->first()->image) }}"
                                        class="cart-img">
                                @endif
                            </td>

                            <td>
                                <strong>{{ $cart->product->name }}</strong>
                            </td>

                            <td>
                                @if ($cart->product->sale_price && $cart->product->sale_price < $cart->product->price)
                                    <div class="price-old">
                                        ₹{{ number_format($cart->product->price, 2) }}
                                    </div>

                                    <div class="price-new">
                                        ₹{{ number_format($cart->product->sale_price, 2) }}
                                    </div>
                                @else
                                    <strong>
                                        ₹{{ number_format($cart->product->price, 2) }}
                                    </strong>
                                @endif
                            </td>

                            <td width="160">
                                <form action="{{ route('cart.update', $cart) }}" method="POST">
                                    @csrf

                                    <input type="number" name="quantity" value="{{ $cart->quantity }}" min="1"
                                        class="form-control qty-input">

                                    <button class="btn btn-primary btn-sm mt-2 w-100 btn-update">
                                        Update
                                    </button>
                                </form>
                            </td>

                            <td>
                                <strong class="text-success">
                                    ₹{{ number_format($total, 2) }}
                                </strong>
                            </td>

                            <td>
                                <form action="{{ route('cart.remove', $cart) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm btn-remove">
                                        Remove
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-cart">
                                    🛒 Your Cart is Empty
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($carts->count())
        <div class="checkout-box text-end">
            <h4>
                Grand Total:
                <span class="text-success fw-bold">
                    ₹{{ number_format($grandTotal, 2) }}
                </span>
            </h4>

            <a href="{{ route('checkout') }}" class="checkout-btn mt-2">
                Proceed To Checkout
            </a>
        </div>
    @endif
@endsection
