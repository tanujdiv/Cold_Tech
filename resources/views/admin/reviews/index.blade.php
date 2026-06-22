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

        .rating {
            font-weight: 600;
            color: #f59e0b;
        }

        .review-text {
            max-width: 300px;
            white-space: normal;
            color: #334155;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .page-title {
                font-size: 22px;
                text-align: center;
            }

            .table {
                font-size: 13px;
            }

            .review-text {
                max-width: 180px;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 20px;
            }
        }
    </style>

    <div class="container">

        <h3 class="page-title">Product Reviews</h3>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card card-modern">
            <div class="card-header-modern">
                Reviews List
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Rating</th>
                                <th>Review</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($reviews as $review)
                                <tr>
                                    <td>{{ $review->id }}</td>

                                    <td>{{ $review->user->name }}</td>

                                    <td>{{ $review->product->name }}</td>

                                    <td class="rating">
                                        {{ $review->rating }}/5 ⭐
                                    </td>

                                    <td class="review-text">
                                        {{ $review->review }}
                                    </td>

                                    <td>
                                        {{ $review->created_at->format('d M Y') }}
                                    </td>

                                    <td>
                                        <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                                            onsubmit="return confirm('Delete Review?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        No Reviews Found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3">
            {{ $reviews->links() }}
        </div>

    </div>
@endsection
