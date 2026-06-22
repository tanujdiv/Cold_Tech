@extends('front.layouts.app')

@section('content')
    <style>
        .shop-header {
            background: linear-gradient(135deg, #0f172a, #2563eb);
            color: white;
            padding: 35px;
            border-radius: 24px;
            margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, .15);
        }

        .filter-box {
            background: rgba(255, 255, 255, .75);
            backdrop-filter: blur(16px);
            padding: 25px;
            border-radius: 24px;
            margin-bottom: 35px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, .08);
        }

        .filter-box .form-control,
        .filter-box .form-select {
            border-radius: 14px;
            min-height: 48px;
        }

        .product-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            background: rgba(255, 255, 255, .85);
            box-shadow: 0 12px 35px rgba(0, 0, 0, .08);
            transition: all .35s ease;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 45px rgba(37, 99, 235, .18);
        }

        .product-image {
            height: 260px;
            width: 100%;
            object-fit: cover;
        }

        .sale-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .price-old {
            text-decoration: line-through;
            color: #ef4444;
            font-size: 14px;
        }

        .price-new {
            color: #16a34a;
            font-size: 22px;
            font-weight: 800;
        }

        .category-text {
            color: #64748b;
            font-size: 14px;
        }

        .btn-shop {
            width: 100%;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            color: white;
            padding: 12px;
            font-weight: 600;
        }

        .btn-shop:hover {
            color: white;
            transform: translateY(-2px);
        }

        .empty-box {
            background: white;
            padding: 50px;
            border-radius: 20px;
            text-align: center;
            color: #64748b;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .06);
        }

        .pagination {
            justify-content: center;
            gap: 4px;
            flex-wrap: wrap;
        }

        .page-link {
            padding: 6px 12px !important;
            border-radius: 8px !important;
            border: 1px solid #dbe2ea;
            color: #2563eb;
        }

        .page-item.active .page-link {
            background: #2563eb;
            border-color: #2563eb;
        }

        @media (max-width: 768px) {
            .shop-header {
                padding: 25px;
                text-align: center;
            }

            .filter-box {
                padding: 18px;
            }

            .product-image {
                height: 220px;
            }
        }
    </style>

    <div class="shop-header">
        <h2 class="mb-2 fw-bold">Shop</h2>
        <p class="mb-0 opacity-75">Browse all available products</p>
    </div>

    <div class="filter-box">
        <form method="GET" action="{{ route('shop') }}" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                    placeholder="Search Products">
            </div>

            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>

                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ isset($category) && $category->id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <button class="btn btn-primary w-100 h-100">
                    Search
                </button>
            </div>
        </form>
    </div>

    <div class="row">
        @forelse($products as $product)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card product-card">
                    <div class="position-relative">
                        @if ($product->sale_price && $product->sale_price < $product->price)
                            <span class="sale-badge">Sale</span>
                        @endif

                        @if ($product->images->count())
                            <img src="{{ asset('storage/products/' . $product->images->first()->image) }}"
                                class="product-image">
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold">{{ $product->name }}</h5>

                        <p class="category-text mb-2">
                            {{ $product->category->name }}
                        </p>

                        @if ($product->sale_price && $product->sale_price < $product->price)
                            <p class="mb-3">
                                <span class="price-old">
                                    ₹{{ number_format($product->price, 2) }}
                                </span>
                                <br>
                                <span class="price-new">
                                    ₹{{ number_format($product->sale_price, 2) }}
                                </span>
                            </p>
                        @else
                            <p class="price-new mb-3">
                                ₹{{ number_format($product->price, 2) }}
                            </p>
                        @endif

                        <div class="mt-auto">
                            <a href="{{ route('product.details', $product) }}" class="btn btn-shop">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        @empty
            <div class="col-12">
                <div class="empty-box">
                    <h4>No Products Found</h4>
                    <p class="mb-0">Try another search or category.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
@endsection
