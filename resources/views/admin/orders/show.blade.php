@extends('layouts.admin')

@section('content')
    <style>
        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 24px;
        }

        .custom-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
            margin-bottom: 24px;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: white;
            padding: 18px 24px;
            font-size: 18px;
            font-weight: 600;
        }

        .card-body-custom {
            padding: 24px;
        }

        .detail-row {
            margin-bottom: 14px;
            font-size: 15px;
        }

        .detail-row strong {
            color: #0f172a;
            min-width: 140px;
            display: inline-block;
        }

        .amount {
            font-weight: 700;
            color: #16a34a;
        }

        .badge-custom {
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pending {
            background: #fef3c7;
            color: #d97706;
        }

        .status-processing {
            background: #dbeafe;
            color: #2563eb;
        }

        .status-shipped {
            background: #cffafe;
            color: #0891b2;
        }

        .status-delivered {
            background: #dcfce7;
            color: #16a34a;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #dc2626;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .table thead th {
            background: #0f172a;
            color: white;
            white-space: nowrap;
        }

        .table td,
        .table th {
            vertical-align: middle;
            white-space: nowrap;
        }

        .form-control {
            border-radius: 14px;
            padding: 12px 14px;
        }

        .btn-custom {
            border-radius: 14px;
            padding: 12px 24px;
            font-weight: 600;
        }

        /* Tablet */
        @media (max-width: 992px) {
            .page-title {
                font-size: 28px;
            }
        }

        /* Mobile */
        @media (max-width: 768px) {
            .top-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .page-title {
                font-size: 24px;
            }

            .card-body-custom {
                padding: 16px;
            }

            .detail-row {
                font-size: 14px;
            }

            .detail-row strong {
                display: block;
                margin-bottom: 4px;
            }

            .btn-custom {
                width: 100%;
            }

            .table {
                font-size: 13px;
            }
        }

        /* Small Mobile */
        @media (max-width: 480px) {
            .page-title {
                font-size: 20px;
            }

            .table {
                font-size: 12px;
            }
        }
    </style>

    <div class="top-bar">
        <h3 class="page-title">Order Details</h3>

        <a href="{{ route('orders.admin.index') }}" class="btn btn-dark btn-custom">
            ← Back
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success shadow-sm border-0">
            {{ session('success') }}
        </div>
    @endif

    {{-- Order Details --}}
    <div class="card custom-card">
        <div class="card-header-custom">
            Order Information
        </div>

        <div class="card-body-custom">
            <div class="detail-row">
                <strong>Order No:</strong> {{ $order->order_number }}
            </div>

            <div class="detail-row">
                <strong>Status:</strong>
                @if ($order->status == 'pending')
                    <span class="badge-custom status-pending">Pending</span>
                @elseif($order->status == 'processing')
                    <span class="badge-custom status-processing">Processing</span>
                @elseif($order->status == 'shipped')
                    <span class="badge-custom status-shipped">Shipped</span>
                @elseif($order->status == 'delivered')
                    <span class="badge-custom status-delivered">Delivered</span>
                @else
                    <span class="badge-custom status-cancelled">Cancelled</span>
                @endif
            </div>

            <div class="detail-row"><strong>Customer:</strong> {{ $order->customer_name }}</div>
            <div class="detail-row"><strong>Email:</strong> {{ $order->customer_email }}</div>
            <div class="detail-row"><strong>Phone:</strong> {{ $order->customer_phone }}</div>
            <div class="detail-row"><strong>Address:</strong> {{ $order->shipping_address }}</div>

            <hr>

            <div class="detail-row">
                <strong>Sub Total:</strong>
                <span class="amount">₹{{ number_format($order->grand_total, 2) }}</span>
            </div>

            <div class="detail-row">
                <strong>Coupon:</strong>
                {{ $order->coupon_code ?? 'N/A' }}
            </div>

            <div class="detail-row">
                <strong>Discount:</strong>
                ₹{{ number_format($order->discount_amount, 2) }}
            </div>

            <div class="detail-row">
                <strong>Final Amount:</strong>
                <span class="amount">₹{{ number_format($order->final_amount, 2) }}</span>
            </div>

            <div class="detail-row">
                <strong>Payment Method:</strong>
                @if ($order->payment_method == 'cod')
                    <span class="badge bg-warning text-dark">Cash On Delivery</span>
                @else
                    <span class="badge bg-primary">Online Payment</span>
                @endif
            </div>

            <div class="detail-row">
                <strong>Payment Status:</strong>
                @if ($order->payment_status == 'paid')
                    <span class="badge bg-success">Paid</span>
                @else
                    <span class="badge bg-danger">Pending</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Update Status --}}
    <div class="card custom-card">
        <div class="card-header-custom">
            Update Status
        </div>

        <div class="card-body-custom">
            <form action="{{ route('orders.admin.status', $order) }}" method="POST">
                @csrf

                <select name="status" class="form-control mb-3">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing
                    </option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>

                <button class="btn btn-success btn-custom">
                    Update Status
                </button>
            </form>
        </div>
    </div>

    {{-- Ordered Products --}}
    <div class="card custom-card">
        <div class="card-header-custom">
            Ordered Products
        </div>

        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($order->items as $item)
                            <tr>
                                <td>{{ $item->product->name ?? 'Product Deleted' }}</td>
                                <td>₹{{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="amount">₹{{ number_format($item->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    No Products Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
