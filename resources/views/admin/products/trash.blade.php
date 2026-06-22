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
            background: linear-gradient(135deg, #334155, #0f172a);
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .back-btn:hover {
            color: white;
            transform: translateY(-2px);
        }

        .custom-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: white;
            white-space: nowrap;
            font-weight: 600;
            border: none;
        }

        .table td {
            vertical-align: middle;
            white-space: nowrap;
        }

        .table tbody tr:hover {
            background: #f8fafc;
        }

        .action-btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .restore-btn {
            border-radius: 12px;
            font-weight: 600;
        }

        .delete-btn {
            border-radius: 12px;
            font-weight: 600;
        }

        .empty-box {
            padding: 40px;
            text-align: center;
            color: #64748b;
            font-size: 18px;
            font-weight: 600;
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

            .table {
                font-size: 13px;
            }

            .action-btns {
                flex-direction: column;
            }

            .action-btns form,
            .action-btns button {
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

    <div class="page-header">
        <h3 class="page-title">Product Trash</h3>

        <a href="{{ route('products.index') }}" class="back-btn">
            ← Back
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success shadow-sm border-0">
            {{ session('success') }}
        </div>
    @endif

    <div class="card custom-card">
        <div class="card-body p-0">
            <div class="table-wrapper">

                @if ($products->count())
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>SKU</th>
                                <th>Deleted At</th>
                                <th width="260">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td>#{{ $product->id }}</td>
                                    <td class="fw-semibold">{{ $product->name }}</td>
                                    <td>{{ $product->sku }}</td>
                                    <td>{{ $product->deleted_at }}</td>

                                    <td>
                                        <div class="action-btns">
                                            <form action="{{ route('products.restore', $product->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <button class="btn btn-success btn-sm restore-btn">
                                                    Restore
                                                </button>
                                            </form>

                                            <form action="{{ route('products.forceDelete', $product->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-danger btn-sm delete-btn"
                                                    onclick="return confirm('Permanent delete?')">
                                                    Permanent Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-box">
                        No Deleted Products Found
                    </div>
                @endif

            </div>
        </div>
    </div>

    @if ($products->count())
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @endif
@endsection
