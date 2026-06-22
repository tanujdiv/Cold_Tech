@extends('layouts.admin')

@section('content')
    <style>
        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
        }

        .custom-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(0, 0, 0, .08);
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
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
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

        .badge-type {
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
        }

        .percent {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .fixed {
            background: #dcfce7;
            color: #15803d;
        }

        .action-btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .add-btn {
            padding: 12px 20px;
            border-radius: 14px;
            font-weight: 600;
        }

        .empty-box {
            text-align: center;
            padding: 40px;
            color: #64748b;
            font-size: 18px;
            font-weight: 500;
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
            .header-wrap {
                flex-direction: column;
                align-items: stretch !important;
                gap: 14px;
            }

            .page-title {
                font-size: 24px;
            }

            .add-btn {
                width: 100%;
            }

            .action-btns {
                flex-direction: column;
            }

            .action-btns a,
            .action-btns form,
            .action-btns button {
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

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4 header-wrap">
            <h3 class="page-title mb-0">Charges / Taxes</h3>

            <a href="{{ route('taxes.create') }}" class="btn btn-primary add-btn">
                + Add Charge
            </a>
        </div>

        <div class="card custom-card">
            <div class="card-header-custom">
                All Charges
            </div>

            <div class="card-body p-0">
                <div class="table-wrapper">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Value</th>
                                <th width="220">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($taxes as $tax)
                                <tr>
                                    <td class="fw-semibold">{{ $tax->name }}</td>

                                    <td>
                                        @if ($tax->type == 'percentage')
                                            <span class="badge-type percent">
                                                Percentage
                                            </span>
                                        @else
                                            <span class="badge-type fixed">
                                                Fixed
                                            </span>
                                        @endif
                                    </td>

                                    <td class="fw-bold text-success">
                                        {{ $tax->type == 'percentage' ? $tax->value . '%' : '₹' . $tax->value }}
                                    </td>

                                    <td>
                                        <div class="action-btns">
                                            <a href="{{ route('taxes.edit', $tax) }}" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('taxes.destroy', $tax) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Delete this charge?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-box">
                                            No Charges Found
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
