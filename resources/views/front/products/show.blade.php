@extends('front.layouts.app')

@section('content')
    <style>
        .product-gallery {
            background: #fff;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .main-image-box {
            overflow: hidden;
            border-radius: 18px;
            border: 1px solid #eee;
            background: #f8f9fa;
        }

        #mainProductImage {
            width: 100%;
            max-height: 500px;
            object-fit: contain;
            transition: transform .4s ease;
            cursor: zoom-in;
        }

        .main-image-box:hover #mainProductImage {
            transform: scale(1.05);
        }

        .thumbnail-img {
            height: 90px;
            width: 100%;
            object-fit: cover;
            cursor: pointer;
            border-radius: 12px;
            border: 2px solid transparent;
            transition: all .3s ease;
        }

        .thumbnail-img:hover {
            transform: scale(1.05);
            border-color: #0d6efd;
        }

        .thumbnail-img.active-thumb {
            border-color: #198754;
            box-shadow: 0 0 10px rgba(25, 135, 84, .4);
        }

        .product-info {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .06);
        }

        .price-old {
            text-decoration: line-through;
            color: red;
        }

        .price-new {
            font-size: 34px;
            font-weight: bold;
            color: #198754;
        }

        .rating-box {
            display: inline-block;
            padding: 8px 15px;
            background: #fff3cd;
            border-radius: 12px;
            margin-bottom: 10px;
        }

        .action-btn {
            width: 100%;
            padding: 14px;
            border-radius: 14px;
            font-weight: 600;
        }

        .modal-img {
            width: 100%;
            max-height: 80vh;
            object-fit: contain;
        }
    </style>

    <div class="row g-4">

        {{-- Left Side Gallery --}}
        <div class="col-md-6">
            <div class="product-gallery">

                @if ($product->images->count())
                    <div class="main-image-box mb-3">
                        <img id="mainProductImage" src="{{ asset('storage/products/' . $product->images->first()->image) }}"
                            data-bs-toggle="modal" data-bs-target="#imageModal">
                    </div>
                @endif

                <div class="row">
                    @foreach ($product->images as $index => $image)
                        <div class="col-3 mb-2">
                            <img src="{{ asset('storage/products/' . $image->image) }}"
                                class="thumbnail-img {{ $index == 0 ? 'active-thumb' : '' }}"
                                onclick="changeMainImage(this)">
                        </div>
                    @endforeach
                </div>

            </div>
        </div>

        {{-- Right Side Info --}}
        <div class="col-md-6">
            <div class="product-info">

                <h2 class="fw-bold mb-3">{{ $product->name }}</h2>

                <div class="rating-box">
                    {{ $averageRating ?? 0 }} ⭐ | {{ $totalReviews }} Reviews
                </div>

                {{-- Price --}}
                @if ($product->sale_price && $product->sale_price < $product->price)
                    @php
                        $discount = round((($product->price - $product->sale_price) / $product->price) * 100);
                    @endphp

                    <div class="mb-3">
                        <h5 class="price-old">
                            ₹{{ number_format($product->price, 2) }}
                        </h5>

                        <div class="price-new">
                            ₹{{ number_format($product->sale_price, 2) }}
                            <span class="badge bg-danger">
                                {{ $discount }}% OFF
                            </span>
                        </div>
                    </div>
                @else
                    <h3 class="mb-3 fw-bold">
                        ₹{{ number_format($product->price, 2) }}
                    </h3>
                @endif


                @if ($product->buttons->count())
                    <hr>
                    <h5>Select Option</h5>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach ($product->buttons as $button)
                            <a href="{{ route('product.details', $button->targetProduct) }}"
                                class="btn btn-outline-primary">
                                {{ $button->button_name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Stock --}}
                <p>
                    <strong>Stock:</strong>

                    @if ($product->stock > 0)
                        <span class="badge bg-success">
                            {{ $product->stock }} Available
                        </span>
                    @else
                        <span class="badge bg-danger">
                            Out Of Stock
                        </span>
                    @endif
                </p>

                @auth
                    @if ($product->stock > 0)
                        <form action="{{ route('cart.add', $product) }}" method="POST">
                            @csrf
                            <button class="btn btn-success action-btn mb-3">
                                🛒 Add To Cart
                            </button>
                        </form>
                    @else
                        <button class="btn btn-secondary action-btn mb-3" disabled>
                            Out Of Stock
                        </button>
                    @endif

                    <form action="{{ route('wishlist.add', $product) }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-danger action-btn">
                            ❤ Add To Wishlist
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary action-btn">
                        Login To Buy
                    </a>
                @endauth

                <hr>

                <h5>Description</h5>
                <p>{{ $product->description }}</p>

            </div>
        </div>
    </div>

    {{-- Image Modal --}}
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content p-3">
                <img id="modalImage" class="modal-img">
            </div>
        </div>
    </div>

    <script>
        function changeMainImage(element) {
            const mainImage = document.getElementById('mainProductImage');
            const modalImage = document.getElementById('modalImage');

            mainImage.src = element.src;
            modalImage.src = element.src;

            document.querySelectorAll('.thumbnail-img').forEach(img => {
                img.classList.remove('active-thumb');
            });

            element.classList.add('active-thumb');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const mainImage = document.getElementById('mainProductImage');
            const modalImage = document.getElementById('modalImage');

            if (mainImage) {
                modalImage.src = mainImage.src;
            }
        });
    </script>
@endsection
