@extends('layouts.admin')

@section('content')
    <style>
        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            overflow: hidden;
        }

        .table thead th {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
            white-space: nowrap;
            font-weight: 600;
        }

        .table td {
            vertical-align: middle;
        }

        .img-thumb {
            width: 110px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .badge-custom {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .action-btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-soft {
            border-radius: 10px;
            padding: 6px 12px;
            font-weight: 600;
        }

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

            .img-thumb {
                width: 80px;
                height: 45px;
            }
        }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h3 class="page-title mb-0">Sliders</h3>

        <a href="{{ route('sliders.create') }}" class="btn btn-primary btn-soft">
            + Add Slider
        </a>
    </div>

    <div class="card card-custom">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sliders as $slider)
                        <tr>
                            <td>#{{ $slider->id }}</td>

                            <td>
                                <img src="{{ asset('storage/' . $slider->image) }}" class="img-thumb">
                            </td>

                            <td class="fw-semibold">
                                {{ $slider->title }}
                            </td>

                            <td>
                                @if ($slider->status)
                                    <span class="badge bg-success badge-custom">Active</span>
                                @else
                                    <span class="badge bg-secondary badge-custom">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-btns">
                                    <a href="{{ route('sliders.edit', $slider) }}" class="btn btn-warning btn-sm btn-soft">
                                        Edit
                                    </a>

                                    <form action="{{ route('sliders.destroy', $slider) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm btn-soft">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                No Sliders Found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
