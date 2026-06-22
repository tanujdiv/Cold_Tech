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
            background: linear-gradient(135deg, #dc2626, #991b1b);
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
            font-weight: 600;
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

        .action-btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .back-btn {
            border-radius: 14px;
            padding: 12px 20px;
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

            .back-btn {
                width: 100%;
            }

            .action-btns {
                flex-direction: column;
            }

            .action-btns form {
                width: 100%;
            }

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

    <div class="d-flex justify-content-between align-items-center mb-4 header-wrap">
        <h3 class="page-title mb-0">Category Trash</h3>

        <a href="{{ route('categories.index') }}" class="btn btn-dark back-btn">
            ← Back
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success shadow-sm border-0">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger shadow-sm border-0">
            {{ session('error') }}
        </div>
    @endif

    <div class="card custom-card">
        <div class="card-header-custom">
            Deleted Categories
        </div>

        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Deleted At</th>
                            <th width="250">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>#{{ $category->id }}</td>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td>{{ $category->slug }}</td>
                                <td>{{ $category->deleted_at }}</td>

                                <td>
                                    <div class="action-btns">
                                        <form action="{{ route('categories.restore', $category->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')

                                            <button class="btn btn-success btn-sm restore-btn">
                                                Restore
                                            </button>
                                        </form>

                                        <form action="{{ route('categories.forceDelete', $category->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-danger btn-sm delete-btn"
                                                onclick="return confirm('Permanent Delete?')">
                                                Permanent Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-box">
                                        No Deleted Categories Found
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
        {{ $categories->links() }}
    </div>
@endsection
