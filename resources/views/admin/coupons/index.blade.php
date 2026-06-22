@extends('layouts.admin')

@section('content')
    <style>
        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 18px;
        }

        .card-modern {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        }

        .card-header-modern {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff;
            padding: 14px 18px;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-add {
            background: #fff;
            color: #2563eb;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 10px;
            text-decoration: none;
            transition: .2s;
        }

        .btn-add:hover {
            background: #e0e7ff;
            color: #1d4ed8;
        }

        .table thead th {
            background: #f1f5f9;
            color: #0f172a;
            font-weight: 600;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            white-space: nowrap;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-active {
            background: #dcfce7;
            color: #16a34a;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #dc2626;
        }

        .action-btns {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .page-title {
                font-size: 22px;
                text-align: center;
            }

            .action-btns {
                flex-direction: column;
            }

            .action-btns a,
            .action-btns button {
                width: 100%;
            }

            .table {
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 20px;
            }
        }
    </style>

    <div class="container">

        <h3 class="page-title">Coupons</h3>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card card-modern">

            <div class="card-header-modern">

                <span>Coupons List</span>

                <a href="{{ route('coupons.create') }}" class="btn-add">
                    + Add Coupon
                </a>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table mb-0">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Code</th>
                                <th>Type</th>
                                <th>Value</th>
                                <th>Min Amount</th>
                                <th>Expiry</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($coupons as $coupon)
                                <tr>

                                    <td>{{ $coupon->id }}</td>
                                    <td><strong>{{ $coupon->code }}</strong></td>
                                    <td>{{ ucfirst($coupon->type) }}</td>
                                    <td>{{ $coupon->value }}</td>
                                    <td>{{ $coupon->minimum_amount }}</td>
                                    <td>{{ $coupon->expiry_date }}</td>

                                    <td>
                                        @if ($coupon->status)
                                            <span class="badge-status badge-active">Active</span>
                                        @else
                                            <span class="badge-status badge-inactive">Inactive</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="action-btns">

                                            <a href="{{ route('coupons.edit', $coupon) }}" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('coupons.destroy', $coupon) }}" method="POST"
                                                onsubmit="return confirm('Delete this coupon?')">

                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-danger btn-sm">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        No Coupons Found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <div class="mt-3">
            {{ $coupons->links() }}
        </div>

    </div>
@endsection
