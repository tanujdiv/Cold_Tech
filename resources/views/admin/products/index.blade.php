@extends('layouts.admin')

@section('content')
    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .page-title {
            margin: 0;
            font-weight: 800;
            font-size: 32px;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .top-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .top-actions .btn {
            border-radius: 14px;
            padding: 10px 18px;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
        }

        .custom-card {
            border: none;
            border-radius: 22px;
            overflow: hidden;
            background: white;
            box-shadow: 0 12px 35px rgba(0, 0, 0, .08);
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
            font-weight: 700;
            border: none;
        }

        .table td {
            vertical-align: middle;
            white-space: nowrap;
            padding: 16px;
        }

        .table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .table tbody tr:hover {
            background: #eef4ff;
        }

        .action-btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .action-btns .btn {
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            padding: 7px 14px;
        }

        .stock-badge {
            padding: 8px 14px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 13px;
            display: inline-block;
        }

        .stock-low {
            background: #fee2e2;
            color: #dc2626;
        }

        .stock-mid {
            background: #fef3c7;
            color: #d97706;
        }

        .stock-high {
            background: #dcfce7;
            color: #16a34a;
        }

        .pagination {
            justify-content: center;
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

            .top-actions {
                width: 100%;
                flex-direction: column;
            }

            .top-actions a {
                width: 100%;
            }

            .page-title {
                font-size: 24px;
                text-align: center;
            }

            .table {
                font-size: 13px;
            }

            .action-btns {
                flex-direction: column;
            }

            .action-btns .btn,
            .action-btns form,
            .action-btns button {
                width: 100%;
            }

            .table td,
            .table th {
                padding: 12px;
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

            .custom-card {
                border-radius: 16px;
            }
        }
    </style>

    <div class="page-header">
        <h3 class="page-title">Products Management</h3>

        <div class="top-actions">
            <a href="{{ route('products.trash') }}" class="btn btn-danger">
                <i class="bi bi-trash"></i> Trash
            </a>

            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add Product
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card custom-card">
        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>SKU</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th width="260">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>#{{ $product->id }}</td>

                                <td class="fw-bold">{{ $product->name }}</td>

                                <td>{{ $product->category?->name ?? 'N/A' }}</td>

                                <td>{{ $product->sku }}</td>

                                <td class="fw-bold text-success">
                                    ₹{{ number_format($product->price, 2) }}
                                </td>

                                <td>
                                    @if ($product->stock <= 5)
                                        <span class="stock-badge stock-low">{{ $product->stock }}</span>
                                    @elseif($product->stock <= 15)
                                        <span class="stock-badge stock-mid">{{ $product->stock }}</span>
                                    @else
                                        <span class="stock-badge stock-high">{{ $product->stock }}</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('products.show', $product) }}" class="btn btn-info btn-sm">
                                            View
                                        </a>

                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('products.destroy', $product) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure?')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 fw-bold text-muted">
                                    No Products Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $products->links() }}
    </div>
@endsection
