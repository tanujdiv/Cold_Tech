@extends('front.layouts.app')

@section('content')
    <style>
        .wishlist-header {
            background: linear-gradient(135deg, #0f172a, #7c3aed);
            color: white;
            padding: 35px;
            border-radius: 24px;
            margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, .15);
        }

        .wishlist-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            background: rgba(255, 255, 255, .82);
            backdrop-filter: blur(16px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, .08);
            transition: all .35s ease;
            height: 100%;
        }

        .wishlist-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 45px rgba(124, 58, 237, .18);
        }

        .wishlist-img {
            height: 260px;
            width: 100%;
            object-fit: cover;
        }

        .product-price {
            font-size: 22px;
            font-weight: 700;
            color: #16a34a;
        }

        .old-price {
            text-decoration: line-through;
            color: #94a3b8;
            font-size: 16px;
        }

        .save-price {
            color: #dc2626;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-view {
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
        }

        .btn-view:hover {
            color: white;
        }

        .btn-remove {
            border-radius: 12px;
            padding: 10px 18px;
        }

        .empty-wishlist {
            background: rgba(255, 255, 255, .85);
            padding: 60px 20px;
            text-align: center;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .06);
            color: #64748b;
        }

        @media (max-width: 768px) {
            .wishlist-header {
                padding: 25px;
                text-align: center;
            }

            .wishlist-img {
                height: 220px;
            }
        }
    </style>

    <div class="wishlist-header">
        <h2 class="mb-2 fw-bold">My Wishlist</h2>
        <p class="mb-0 opacity-75">Products you saved for later</p>
    </div>

    <div class="row">
        @forelse($wishlists as $wishlist)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card wishlist-card">

                    @if ($wishlist->product->images->count())
                        <img src="{{ asset('storage/products/' . $wishlist->product->images->first()->image) }}"
                            class="wishlist-img">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold mb-3">
                            {{ $wishlist->product->name }}
                        </h5>

                        @php
                            $product = $wishlist->product;
                            $hasSale = $product->sale_price && $product->sale_price < $product->price;
                            $saved = $product->price - $product->sale_price;
                        @endphp

                        @if($hasSale)
                            <p class="old-price mb-1">
                                ₹{{ number_format($product->price, 2) }}
                            </p>

                            <p class="product-price mb-1">
                                ₹{{ number_format($product->sale_price, 2) }}
                            </p>

                            <p class="save-price mb-4">
                                Save ₹{{ number_format($saved, 2) }}
                            </p>
                        @else
                            <p class="product-price mb-4">
                                ₹{{ number_format($product->price, 2) }}
                            </p>
                        @endif

                        <div class="mt-auto d-grid gap-2">
                            <a href="{{ route('product.details', $wishlist->product) }}" class="btn-view text-center">
                                View
                            </a>

                            <form action="{{ route('wishlist.remove', $wishlist) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-remove w-100">
                                    Remove
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        @empty
            <div class="col-12">
                <div class="empty-wishlist">
                    <h4>❤️ Wishlist Empty</h4>
                    <p class="mb-0">Save products here to view later.</p>
                </div>
            </div>
        @endforelse
    </div>
@endsection

