@extends('layouts.admin')

@section('content')
    <style>
        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 20px;
        }

        .custom-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
            background: white;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: white;
            padding: 18px 24px;
            font-size: 20px;
            font-weight: 600;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #0f172a;
            color: white;
            font-weight: 600;
            white-space: nowrap;
            padding: 16px;
        }

        .table td {
            vertical-align: middle;
            white-space: nowrap;
            padding: 16px;
        }

        .table tbody tr:hover {
            background: #f8fafc;
        }

        .order-no {
            font-weight: 700;
            color: #2563eb;
        }

        .amount {
            font-weight: 700;
            color: #16a34a;
        }

        .badge-custom {
            padding: 8px 14px;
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

        .view-btn {
            border-radius: 12px;
            padding: 8px 16px;
            font-weight: 600;
        }

        .empty-box {
            padding: 50px 20px;
            text-align: center;
            color: #64748b;
        }

        /* Tablet */
        @media (max-width: 992px) {
            .page-title {
                font-size: 28px;
            }

            .table {
                font-size: 14px;
            }
        }

        /* Mobile */
        @media (max-width: 768px) {
            .page-title {
                font-size: 24px;
            }

            .card-header-custom {
                font-size: 18px;
                padding: 15px;
            }

            .table {
                font-size: 13px;
            }

            .table th,
            .table td {
                padding: 12px;
            }

            .view-btn {
                width: 100%;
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

    <h3 class="page-title">Orders Management</h3>

    <form method="GET" action="{{ route('orders.admin.index') }}" class="mb-4">
        <div class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                    placeholder="Search by Order ID or Customer Name">
            </div>

            <div class="col-auto">
                <button class="btn btn-primary">
                    Search
                </button>
            </div>

            @if (request('search'))
                <div class="col-auto">
                    <a href="{{ route('orders.admin.index') }}" class="btn btn-secondary">
                        Clear
                    </a>
                </div>
            @endif
        </div>
    </form>
  


    <div class="card custom-card">
        <div class="card-header-custom">
            All Orders
        </div>

        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Order No</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="order-no">
                                    {{ $order->order_number }}
                                </td>

                                <td>
                                    {{ $order->customer_name }}
                                </td>

                                <td class="amount">
                                    ₹{{ number_format($order->grand_total, 2) }}
                                </td>

                                <td>
                                    @if ($order->status == 'pending')
                                        <span class="badge-custom status-pending">
                                            Pending
                                        </span>
                                    @elseif($order->status == 'processing')
                                        <span class="badge-custom status-processing">
                                            Processing
                                        </span>
                                    @elseif($order->status == 'shipped')
                                        <span class="badge-custom status-shipped">
                                            Shipped
                                        </span>
                                    @elseif($order->status == 'delivered')
                                        <span class="badge-custom status-delivered">
                                            Delivered
                                        </span>
                                    @else
                                        <span class="badge-custom status-cancelled">
                                            Cancelled
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('orders.admin.show', $order) }}"
                                        class="btn btn-primary btn-sm view-btn">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-box">
                                        <h5>No Orders Found</h5>
                                        <p class="mb-0">There are no orders available right now.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
@endsection
