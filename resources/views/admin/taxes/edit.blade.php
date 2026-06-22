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
            background: linear-gradient(135deg, #f59e0b, #d97706);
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
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, .15);
        }

        .submit-btn {
            border: none;
            padding: 14px 26px;
            border-radius: 14px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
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

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4 header-wrap">
            <h3 class="page-title mb-0">Edit Charge</h3>

            <a href="{{ route('taxes.index') }}" class="btn btn-dark back-btn">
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
                Update Charge Details
            </div>

            <div class="card-body-custom">
                <form action="{{ route('taxes.update', $tax) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Charge Name</label>
                        <input type="text" name="name" value="{{ old('name', $tax->name) }}" class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <option value="fixed" {{ old('type', $tax->type) == 'fixed' ? 'selected' : '' }}>
                                Fixed
                            </option>

                            <option value="percentage" {{ old('type', $tax->type) == 'percentage' ? 'selected' : '' }}>
                                Percentage
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Value</label>
                        <input type="number" step="0.01" name="value" value="{{ old('value', $tax->value) }}"
                            class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ old('status', $tax->status) == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ old('status', $tax->status) == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <button class="submit-btn">
                        Update Charge
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
