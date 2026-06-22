@extends('layouts.admin')

@section('content')
    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

       
        .stat-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
            padding: 20px;
            background: #fff;
            height: 100%;
        }

        .stat-title {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 700;
            color: #0f172a;
        }

        .card-modern {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
            overflow: hidden;
        }

        .card-header-modern {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff;
            padding: 14px 18px;
            font-weight: 600;
        }

        .table thead th {
            background: #f1f5f9;
            color: #0f172a;
            font-weight: 600;
            white-space: nowrap;
        }

        .table td {
            white-space: nowrap;
            vertical-align: middle;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .page-title {
                font-size: 22px;
            }

            .stat-value {
                font-size: 22px;
            }

            .table {
                font-size: 13px;
            }

            .card-body {
                padding: 14px !important;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 20px;
            }

          

            .stat-value {
                font-size: 20px;
            }
        }
    </style>

    <div class="page-header">
        <h3 class="page-title">Sales Reports</h3>

    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-title">Today's Sales</div>
                <div class="stat-value">₹{{ number_format($todayRevenue, 2) }}</div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-title">This Month Sales</div>
                <div class="stat-value">₹{{ number_format($monthRevenue, 2) }}</div>
            </div>
        </div>
    </div>

    <div class="card card-modern mb-4">
        <div class="card-header-modern">
            Filter Report
        </div>

        <div class="card-body">
            <form method="GET">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control">
                    </div>

                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn-primary w-100">
                            Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-modern mb-4">
        <div class="card-body">
            <h5 class="mb-2">Filtered Revenue</h5>
            <h2 class="text-success mb-0">
                ₹{{ number_format($totalRevenue, 2) }}
            </h2>
        </div>
    </div>

    <div class="card card-modern">
        <div class="card-header-modern">
            Orders List
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Order No</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ ucfirst($order->status) }}</td>
                                <td>₹{{ number_format($order->final_amount, 2) }}</td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    No Orders Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $orders->links() }}
    </div>
@endsection
