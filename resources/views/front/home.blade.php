@extends('front.layouts.app')

@section('content')
    <style>
        body {
            background: radial-gradient(circle at top right, #dbeafe 0%, transparent 30%),
                radial-gradient(circle at bottom left, #ede9fe 0%, transparent 30%),
                linear-gradient(135deg, #f8fafc, #eef2ff);
            min-height: 100vh;
        }

        /* ================= HERO ================= */
        .hero-box {
            background: linear-gradient(135deg, #0f172a, #2563eb);
            color: #fff;
            border-radius: 28px;
            padding: 70px 50px;
            margin-bottom: 50px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .18);
            position: relative;
            overflow: hidden;
        }

        .hero-box::before {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            background: rgba(255, 255, 255, .08);
            border-radius: 50%;
            top: -80px;
            right: -80px;
        }

        .hero-img {
            max-height: 360px;
            width: 100%;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .25);
        }

        /* ================= SECTION TITLE ================= */
        .section-title {
            font-size: 30px;
            font-weight: 800;
            margin: 40px 0 25px;
            color: #111827;
            position: relative;
        }

        .section-title::after {
            content: "";
            width: 70px;
            height: 4px;
            background: linear-gradient(90deg, #2563eb, #7c3aed);
            display: block;
            margin-top: 8px;
            border-radius: 10px;
        }

        /* ================= CARDS ================= */
        .card-ui {
            border: 0;
            border-radius: 20px;
            overflow: hidden;
            background: rgba(255, 255, 255, .75);
            backdrop-filter: blur(12px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            transition: .3s ease;
            height: 100%;
        }

        .card-ui:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 40px rgba(37, 99, 235, .15);
        }

        .product-img {
            height: 240px;
            width: 100%;
            object-fit: cover;
        }

        /* ================= PRICES ================= */
        .price-old {
            text-decoration: line-through;
            color: #94a3b8;
            font-size: 13px;
        }

        .price-new {
            font-size: 20px;
            font-weight: 800;
            color: #2563eb;
        }

        /* ================= BADGES ================= */
        .sale-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #ef4444;
            color: #fff;
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 999px;
            font-weight: 700;
        }

        /* ================= BUTTONS ================= */
        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            border-radius: 12px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            border-radius: 12px;
        }

        .btn-outline-primary {
            border: 2px solid #2563eb;
            border-radius: 12px;
        }

        .btn-outline-primary:hover {
            background: #2563eb;
            color: #fff;
        }

        /* ================= CUSTOM BOX ================= */
        .customization-box {
            background: linear-gradient(135deg, #fff7ed, #fffbeb);
            border: 1px solid #fed7aa;
            border-radius: 24px;
            padding: 35px;
            margin-bottom: 50px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
        }

        .customization-box h3 {
            color: #9a3412;
            font-weight: 800;
        }

        .customization-box p {
            color: #7c2d12;
            margin-bottom: 0;
        }

        .btn-call {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            border: none;
        }

        /* ================= CAROUSEL ================= */
        .carousel-inner img {
            height: 500px;
            object-fit: cover;
            border-radius: 20px;
        }

        @media (max-width: 768px) {
            .hero-box {
                padding: 35px 20px;
                text-align: center;
            }

            .carousel-inner img {
                height: 260px;
            }

            .product-img {
                height: 200px;
            }
        }
    </style>

    {{-- ================= HERO ================= --}}
    <div class="hero-box">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="fw-bold">
                    {{ $setting?->hero_title ?? 'Cold Tech' }}
                </h1>

                <p class="lead mt-3">
                    {{ $setting?->hero_subtitle ?? 'Professional Industrial Weighing Solutions' }}
                </p>

                <a href="{{ $setting?->hero_button_url ?? route('shop') }}" class="btn btn-light btn-lg mt-3">
                    Shop Now
                </a>
            </div>

            <div class="col-lg-6 text-center mt-3 mt-lg-0">
                @if ($setting?->hero_image)
                    <img src="{{ asset('storage/' . $setting->hero_image) }}" class="hero-img">
                @endif
            </div>
        </div>
    </div>

    {{-- ================= CUSTOMIZATION ================= --}}
    <div class="customization-box">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h3>🎨 Customization Available</h3>

                <p>
                    Custom size, weight capacity, branding aur special requirements ke liye
                    hum customization provide karte hain. Apni requirement discuss karne ke liye
                    hume call karein.
                </p>
            </div>

            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                @if ($setting?->phone)
                    <a href="tel:{{ $setting->phone }}" class="btn btn-call btn-lg">
                        📞 Call Now
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- ================= SLIDER ================= --}}
    @if ($sliders->count())
        <div id="homeSlider" class="carousel slide mb-5" data-bs-ride="carousel">
            <div class="carousel-inner">

                @foreach ($sliders as $slider)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <img src="{{ asset('storage/' . $slider->image) }}" class="d-block w-100">

                        <div class="carousel-caption bg-dark bg-opacity-50 rounded">
                            <h4>{{ $slider->title }}</h4>
                            <p>{{ $slider->subtitle }}</p>

                            @if ($slider->button_text)
                                <a href="{{ $slider->button_url }}" class="btn btn-primary">
                                    {{ $slider->button_text }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    @endif

    {{-- ================= CATEGORIES ================= --}}
    <h2 class="section-title">Featured Categories</h2>

    <div class="row">
        @foreach ($featuredCategories as $category)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card card-ui text-center p-3">
                    <h5>{{ $category->name }}</h5>
                    <a href="{{ route('category.products', $category) }}" class="btn btn-outline-primary mt-2">
                        View Products
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ================= FEATURED PRODUCTS ================= --}}
    <h2 class="section-title">Featured Products</h2>

    <div class="row">
        @forelse($featuredProducts as $product)
            @php
                $hasSale = $product->sale_price && $product->sale_price < $product->price;
            @endphp

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card card-ui">

                    <div class="position-relative">
                        @if ($hasSale)
                            <span class="sale-badge">Sale</span>
                        @endif

                        @if ($product->images->count())
                            <img src="{{ asset('storage/products/' . $product->images->first()->image) }}"
                                class="product-img">
                        @endif
                    </div>

                    <div class="card-body">
                        <h5 class="fw-bold">{{ $product->name }}</h5>

                        @if ($hasSale)
                            <div class="price-old">₹{{ number_format($product->price, 2) }}</div>
                            <div class="price-new">₹{{ number_format($product->sale_price, 2) }}</div>
                        @else
                            <div class="price-new text-dark">₹{{ number_format($product->price, 2) }}</div>
                        @endif

                        <div class="mt-3 d-grid gap-2">
                            <a href="{{ route('product.details', $product) }}" class="btn btn-outline-primary">
                                Details
                            </a>

                            @auth
                                @if ($product->stock > 0)
                                    <form action="{{ route('cart.add', $product) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-success w-100">Add To Cart</button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary" disabled>Out of Stock</button>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-success">Login to Buy</a>
                            @endauth
                        </div>
                    </div>

                </div>
            </div>

        @empty
            <div class="alert alert-info">No featured products found.</div>
        @endforelse
    </div>

    {{-- ================= NEW ARRIVALS ================= --}}
    <h2 class="section-title">New Arrivals</h2>

    <div class="row">
        @foreach ($latestProducts as $product)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card card-ui">

                    @if ($product->images->count())
                        <img src="{{ asset('storage/products/' . $product->images->first()->image) }}" class="product-img">
                    @endif

                    <div class="card-body">
                        <h5>{{ $product->name }}</h5>
                        <div class="price-new">
                            ₹{{ number_format($product->sale_price && $product->sale_price < $product->price ? $product->sale_price : $product->price, 2) }}
                        </div>

                        <a href="{{ route('product.details', $product) }}" class="btn btn-primary w-100 mt-2">
                            View Product
                        </a>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    {{-- ================= BEST SELLING ================= --}}
    <h2 class="section-title">Best Selling</h2>

    <div class="row">
        @foreach ($bestSellingProducts as $product)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card card-ui">

                    @if ($product->images->count())
                        <img src="{{ asset('storage/products/' . $product->images->first()->image) }}" class="product-img">
                    @endif

                    <div class="card-body">
                        <h5>{{ $product->name }}</h5>
                        <div class="price-new">₹{{ number_format($product->sale_price ?? $product->price, 2) }}</div>
                        <small class="text-muted">Sold: {{ $product->sold_count }}</small>

                        <a href="{{ route('product.details', $product) }}" class="btn btn-primary w-100 mt-2">
                            View Product
                        </a>
                    </div>

                </div>
            </div>
        @endforeach
    </div>
@endsection
