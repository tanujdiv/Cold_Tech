@extends('front.layouts.app')

@section('content')
    <style>
        .orders-header {
            background: linear-gradient(135deg, #0f172a, #2563eb);
            color: white;
            padding: 35px;
            border-radius: 24px;
            margin-bottom: 30px;
        }

        .order-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .order-card {
            background: #fff;
            border-radius: 20px;
            padding: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
            transition: .3s;
            border: 1px solid #eef2f7;
        }

        .order-card:hover {
            transform: translateY(-5px);
        }

        .order-top {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 12px;
        }

        .order-img {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
        }

        .order-no {
            font-weight: 700;
            color: #0f172a;
            font-size: 15px;
        }

        .order-info {
            font-size: 14px;
            color: #475569;
            margin-bottom: 6px;
        }

        .badge-custom {
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .btn-view {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 14px;
            border-radius: 12px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
        }

        .btn-view:hover {
            background: #1d4ed8;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 50px;
            color: #64748b;
            font-size: 18px;
            grid-column: 1 / -1;
        }

        /* Tablet */
        @media (max-width: 992px) {
            .order-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Mobile */
        @media (max-width: 600px) {
            .order-grid {
                grid-template-columns: 1fr;
            }

            .orders-header {
                padding: 25px;
                text-align: center;
            }
        }
    </style>

    <div class="orders-header">
        <h2 class="mb-0 fw-bold">My Orders</h2>
        <p class="mb-0 mt-2 opacity-75">Track all your orders easily</p>
    </div>

    <div class="order-grid">

        @forelse($orders as $order)
            <div class="order-card">

                {{-- IMAGE (first product image) --}}
                <div class="order-top">
                    @php
                        $firstItem = $order->items->first();
                        $img =
                            $firstItem && $firstItem->product && $firstItem->product->images->first()
                                ? asset('storage/products/' . $firstItem->product->images->first()->image)
                                : 'https://via.placeholder.com/60';
                    @endphp

                    <img src="{{ $img }}" class="order-img">

                    <div>
                        <div class="order-no">{{ $order->order_number }}</div>
                        <div class="order-info">
                            ₹{{ number_format($order->grand_total, 2) }}
                        </div>
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="order-info">
                    Status:

                    @if ($order->status == 'pending')
                        <span class="badge bg-warning text-dark badge-custom">Pending</span>
                    @elseif($order->status == 'processing')
                        <span class="badge bg-primary badge-custom">Processing</span>
                    @elseif($order->status == 'shipped')
                        <span class="badge bg-info text-dark badge-custom">Shipped</span>
                    @elseif($order->status == 'delivered')
                        <span class="badge bg-success badge-custom">Delivered</span>
                    @else
                        <span class="badge bg-danger badge-custom">Cancelled</span>
                    @endif
                </div>

                <div class="order-info">
                    Date: {{ $order->created_at->format('d M Y') }}
                </div>

                @if ($order->status == 'delivered')
                    <span class="badge bg-success badge-custom mb-2">
                        Eligible For Review
                    </span>
                @endif

                <br>

                <a href="{{ route('orders.show', $order) }}" class="btn-view">
                    View Details
                </a>

            </div>

        @empty
            <div class="empty-state">
                📦 No Orders Found
            </div>
        @endforelse

    </div>

    <div class="mt-4">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
@endsection
