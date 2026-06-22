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

        .card-body-custom {
            padding: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border-radius: 14px;
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
        }

        textarea.form-control {
            min-height: 130px;
            resize: vertical;
        }

        .check-wrap {
            background: #f8fafc;
            border-radius: 14px;
            padding: 14px 16px;
        }

        .submit-btn {
            border: none;
            padding: 14px 28px;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-weight: 600;
            transition: .3s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        .back-btn {
            border-radius: 14px;
            padding: 12px 20px;
        }

        /* Tablet */
        @media (max-width: 992px) {
            .page-title {
                font-size: 28px;
            }

            .card-body-custom {
                padding: 22px;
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

            .card-body-custom {
                padding: 18px;
            }

            .submit-btn,
            .back-btn {
                width: 100%;
            }
        }

        /* Small Mobile */
        @media (max-width: 480px) {
            .page-title {
                font-size: 20px;
            }

            .form-control,
            .form-select {
                font-size: 14px;
            }
        }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-4 header-wrap">
        <h3 class="page-title mb-0">Edit Category</h3>

        <a href="{{ route('categories.index') }}" class="btn btn-dark back-btn">
            ← Back
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm border-0">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card custom-card">
        <div class="card-header-custom">
            Update Category Details
        </div>

        <div class="card-body-custom">
            <form action="{{ route('categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ old('status', $category->status) ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ !old('status', $category->status) ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="check-wrap mb-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="featured" value="1"
                            @checked(old('featured', $category->featured ?? false))>

                        <label class="form-check-label">
                            Featured Category
                        </label>
                    </div>
                </div>

                <button class="submit-btn">
                    Update Category
                </button>
            </form>
        </div>
    </div>
@endsection
