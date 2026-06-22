@extends('layouts.admin')

@section('content')
    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .back-btn {
            border: none;
            padding: 12px 22px;
            border-radius: 14px;
            background: linear-gradient(135deg, #475569, #334155);
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: .3s;
        }

        .back-btn:hover {
            color: white;
            transform: translateY(-2px);
        }

        .product-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
        }

        .card-header-custom {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: white;
            padding: 20px 28px;
            font-size: 22px;
            font-weight: 700;
        }

        .card-body-custom {
            padding: 30px;
        }

        .detail-row {
            padding: 14px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .detail-label {
            font-weight: 700;
            color: #334155;
        }

        .detail-value {
            color: #475569;
        }

        .price {
            color: #16a34a;
            font-weight: 700;
            font-size: 18px;
        }

        .old-price {
            text-decoration: line-through;
            color: #dc2626;
            font-weight: 600;
        }

        .stock-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
        }

        .stock-low {
            background: #fee2e2;
            color: #dc2626;
        }

        .stock-mid {
            background: #fef3c7;
            color: #d97706;
        }

        .stock-high {
            background: #dcfce7;
            color: #16a34a;
        }

        .image-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .image-card:hover {
            transform: translateY(-6px);
        }

        .product-image {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }

        /* Tablet */
        @media (max-width: 992px) {
            .page-title {
                font-size: 28px;
            }

            .card-body-custom {
                padding: 22px;
            }
        }

        /* Mobile */
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: stretch;
            }

            .back-btn {
                width: 100%;
                text-align: center;
            }

            .page-title {
                font-size: 24px;
            }

            .card-header-custom {
                font-size: 18px;
                padding: 16px;
            }

            .card-body-custom {
                padding: 16px;
            }

            .product-image {
                height: 180px;
            }
        }

        /* Small Mobile */
        @media (max-width: 480px) {
            .page-title {
                font-size: 20px;
            }

            .detail-label,
            .detail-value {
                font-size: 14px;
            }
        }
    </style>

    <div class="page-header">
        <h3 class="page-title">{{ $product->name }}</h3>

        <a href="{{ route('products.index') }}" class="back-btn">
            ← Back to Products
        </a>
    </div>

    <div class="card product-card">
        <div class="card-header-custom">
            Product Details
        </div>

        <div class="card-body-custom">

            <div class="detail-row">
                <span class="detail-label">Category:</span>
                <span class="detail-value">{{ $product->category->name ?? 'N/A' }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">SKU:</span>
                <span class="detail-value">{{ $product->sku }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Price:</span>
                <span class="price">₹{{ number_format($product->price, 2) }}</span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Sale Price:</span>

                @if ($product->sale_price)
                    <span class="price">
                        ₹{{ number_format($product->sale_price, 2) }}
                    </span>
                @else
                    <span class="detail-value">N/A</span>
                @endif
            </div>

            @if ($product->sale_price)
                <div class="detail-row">
                    <span class="detail-label">Display Price:</span>
                    <span class="old-price">
                        ₹{{ number_format($product->price, 2) }}
                    </span>

                    <span class="price ms-2">
                        ₹{{ number_format($product->sale_price, 2) }}
                    </span>
                </div>
            @endif

            <div class="detail-row">
                <span class="detail-label">Stock:</span>

                @if ($product->stock <= 5)
                    <span class="stock-badge stock-low">{{ $product->stock }}</span>
                @elseif($product->stock <= 15)
                    <span class="stock-badge stock-mid">{{ $product->stock }}</span>
                @else
                    <span class="stock-badge stock-high">{{ $product->stock }}</span>
                @endif
            </div>

            <div class="detail-row border-0">
                <p class="detail-label mb-2">Description:</p>
                <p class="detail-value mb-0">
                    {{ $product->description ?? 'No description available.' }}
                </p>
            </div>

        </div>
    </div>

    <div class="mt-5">
        <h4 class="fw-bold mb-4">Product Images</h4>

        <div class="row">
            @forelse($product->images as $image)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card image-card">
                        <img src="{{ asset('storage/products/' . $image->image) }}" class="product-image">
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-secondary text-center">
                        No Images Found
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
