<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $setting?->site_name ?? 'Cold Tech' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2563eb;
            --secondary: #7c3aed;
            --dark: #0f172a;
            --text: #1e293b;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top right, #dbeafe 0%, transparent 25%),
                radial-gradient(circle at bottom left, #ede9fe 0%, transparent 25%),
                linear-gradient(135deg, #f8fafc, #eef2ff);
            font-family: Inter, Arial, sans-serif;
            color: var(--text);
        }

        .navbar {
            background: rgba(15, 23, 42, 0.88) !important;
            backdrop-filter: blur(16px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
            padding: 16px 0;
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: 800;
            color: white !important;
        }

        .navbar-brand img {
            border-radius: 12px;
        }

        .nav-link {
            color: rgba(255, 255, 255, .85) !important;
            padding: 10px 16px !important;
            border-radius: 12px;
            transition: .3s;
            font-weight: 500;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, .08);
            color: white !important;
            transform: translateY(-2px);
        }

        .dropdown-menu {
            border: none;
            border-radius: 18px;
            padding: 10px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, .12);
        }

        .dropdown-item {
            border-radius: 12px;
            padding: 10px 14px;
        }

        .dropdown-item:hover {
            background: #eef2ff;
        }

        .badge {
            border-radius: 999px;
            padding: 5px 10px;
            font-size: 11px;
        }

        .main-wrapper {
            min-height: calc(100vh - 160px);
            padding: 40px 0;
        }

        .btn {
            border-radius: 14px;
        }

        .floating-help {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 9999;
        }

        .main-btn {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            border: none;
            font-size: 28px;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: white;
            box-shadow: 0 15px 30px rgba(37, 99, 235, .35);
            transition: .3s;
        }

        .main-btn:hover {
            transform: scale(1.08) rotate(6deg);
        }

        .help-menu {
            opacity: 0;
            transform: translateY(20px);
            pointer-events: none;
            transition: .35s;
            margin-bottom: 15px;
        }

        .floating-help.show .help-menu {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .help-menu a {
            display: block;
            margin-bottom: 10px;
            border-radius: 14px;
            padding: 12px 18px;
            font-weight: 600;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .12);
        }

        .footer {
            margin-top: 60px;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
            padding: 60px 0 25px;
        }

        .footer h5 {
            font-weight: 700;
            margin-bottom: 20px;
        }

        .footer a {
            color: rgba(255, 255, 255, .75);
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: .3s;
        }

        .footer a:hover {
            color: white;
            padding-left: 4px;
        }

        .footer-bottom {
            margin-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, .1);
            padding-top: 20px;
            text-align: center;
            color: rgba(255, 255, 255, .6);
        }

        @media (max-width: 992px) {
            .navbar-collapse {
                margin-top: 15px;
                background: rgba(30, 41, 59, .95);
                padding: 20px;
                border-radius: 20px;
            }

            .nav-link {
                margin-bottom: 8px;
            }
        }

        @media (max-width: 768px) {
            .main-wrapper {
                padding: 25px 0;
            }

            .floating-help {
                right: 18px;
                bottom: 18px;
            }

            .main-btn {
                width: 58px;
                height: 58px;
                font-size: 24px;
            }

            .help-menu a {
                padding: 10px 14px;
                font-size: 14px;
            }

            .footer {
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 18px;
            }

            .nav-link {
                font-size: 14px;
            }

            .badge {
                font-size: 10px;
            }
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .brand-main {
            font-size: 24px;
            font-weight: 800;
            color: #fff;
            letter-spacing: 0.5px;
        }

        .brand-sub {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.65);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        @media (max-width: 576px) {
            .brand-main {
                font-size: 18px;
            }

            .brand-sub {
                font-size: 9px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-3" href="{{ route('home') }}">
                @if ($setting?->logo)
                    <img src="{{ asset('storage/' . $setting->logo) }}" height="45" width="45"
                        style="object-fit: cover; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
                @endif

                <div class="brand-text">
                    <span class="brand-main">
                        {{ $setting?->site_name ?? 'Cold Tech' }}
                    </span>
                    <small class="brand-sub">Industrial Solutions</small>
                </div>
            </a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbar">
                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('shop') }}">Shop</a>
                    </li>



                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-person-circle"></i> Login
                            </a>
                        </li>

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">
                                    Register
                                </a>
                            </li>
                        @endif
                    @endguest

                    @auth
                        @if (auth()->user()->hasAnyRole(['admin', 'manager', 'employee']))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                        @endif

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart.index') }}">
                                <i class="bi bi-cart"></i> Cart
                                <span class="badge bg-danger">{{ auth()->user()->carts()->count() }}</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('wishlist.index') }}">
                                Wishlist
                                <span class="badge bg-danger">{{ auth()->user()->wishlists()->count() }}</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders.index') }}">Orders</a>
                        </li>

                        @if (auth()->user()->hasRole('customer'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('customer.dashboard') }}">
                                    My Account
                                </a>
                            </li>
                        @endif

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                {{ auth()->user()->name }}
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container main-wrapper">
        @yield('content')
    </div>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>{{ $setting?->site_name ?? 'Cold Tech' }}</h5>
                    <p>
                        Professional industrial weighing solutions with quality and trust.
                    </p>
                </div>

                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('shop') }}">Shop</a>
                    <a href="{{ route('cart.index') }}">Cart</a>
                </div>

                <div class="col-md-4 mb-4">
                    <h5>Contact</h5>
                    @if ($setting?->phone)
                        <a href="tel:{{ $setting->phone }}">📞 {{ $setting->phone }}</a>
                    @endif

                    @if ($setting?->email)
                        <a href="mailto:{{ $setting->email }}">✉ {{ $setting->email }}</a>
                    @endif
                </div>
            </div>

            <div class="footer-bottom">
                © {{ date('Y') }} {{ $setting?->site_name ?? 'Cold Tech' }}. All rights reserved.
            </div>
        </div>
    </footer>

    <div class="floating-help" id="floatingHelp">

        @php
            $setting = \App\Models\Setting::first();
        @endphp

        @if ($setting?->phone || $setting?->email || $setting?->whatsapp)
            <div class="help-menu">
                <a href="tel:{{ $setting->phone }}" class="btn btn-primary">
                    <i class="bi bi-telephone-fill"></i> Call Us
                </a>

                <a href="mailto:{{ $setting->email }}" class="btn btn-dark">
                    <i class="bi bi-envelope-fill"></i> Email
                </a>

                <a href="https://wa.me/{{ $setting->whatsapp }}" target="_blank" class="btn btn-success">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
            </div>
        @endif

        <button class="main-btn" onclick="toggleHelp()">
            <i class="bi bi-headset"></i>
        </button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleHelp() {
            document.getElementById('floatingHelp').classList.toggle('show');
        }
    </script>

</body>

</html>
