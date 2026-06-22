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

        .top-actions {
            display: flex;
            gap: 10px;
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
            font-weight: 600;
            white-space: nowrap;
            border: none;
        }

        .table td {
            vertical-align: middle;
            white-space: nowrap;
        }

        .table tbody tr:hover {
            background: #f8fafc;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .active-status {
            background: #dcfce7;
            color: #16a34a;
        }

        .inactive-status {
            background: #fee2e2;
            color: #dc2626;
        }

        .action-btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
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

            .top-actions {
                flex-direction: column;
                width: 100%;
            }

            .top-actions a {
                width: 100%;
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

            .action-btns a,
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
        <h3 class="page-title">Categories</h3>

        <div class="top-actions">
            <a href="{{ route('categories.trash') }}" class="btn btn-danger">
                <i class="bi bi-trash"></i> Trash
            </a>

            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add Category
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success shadow-sm border-0">
            {{ session('success') }}
        </div>
    @endif

    <div class="card custom-card">
        <div class="card-body p-0">
            <div class="table-wrapper">

                @if ($categories->count())
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th width="200">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td>#{{ $category->id }}</td>

                                    <td class="fw-semibold">
                                        {{ $category->name }}
                                    </td>

                                    <td>{{ $category->slug }}</td>

                                    <td style="max-width: 250px; white-space: normal;">
                                        {{ $category->description ?: 'N/A' }}
                                    </td>

                                    <td>
                                        @if ($category->status)
                                            <span class="status-badge active-status">
                                                Active
                                            </span>
                                        @else
                                            <span class="status-badge inactive-status">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="action-btns">
                                            <a href="{{ route('categories.edit', $category) }}"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('categories.destroy', $category) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure?')">
                                                    Delete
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
                        No Categories Found
                    </div>
                @endif

            </div>
        </div>
    </div>

    @if ($categories->count())
        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    @endif
@endsection
