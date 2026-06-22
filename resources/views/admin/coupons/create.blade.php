@extends('layouts.admin')

@section('content')
    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: #0f172a;
        }

        .back-btn {
            background: #0f172a;
            color: #fff;
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            transition: .3s;
            font-weight: 500;
        }

        .back-btn:hover {
            background: #1e293b;
            color: #fff;
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            overflow: hidden;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: white;
            padding: 16px 20px;
            font-weight: 600;
        }

        .card-body-custom {
            padding: 25px;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 10px 14px;
        }

        .submit-btn {
            width: 100%;
            border: none;
            padding: 12px;
            border-radius: 12px;
            background: linear-gradient(135deg, #16a34a, #15803d);
            color: white;
            font-weight: 600;
            transition: .3s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 22px;
            }

            .card-body-custom {
                padding: 18px;
            }
        }
    </style>

    <div class="page-header">
        <h3 class="page-title">Create Coupon</h3>

        <a href="{{ route('coupons.index') }}" class="back-btn">
            ← Back
        </a>
    </div>

    <div class="card card-custom">

        <div class="card-header-custom">
            Add New Coupon
        </div>

        <div class="card-body-custom">

            <form action="{{ route('coupons.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Code</label>
                    <input type="text" name="code" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Type</label>
                    <select name="type" class="form-select">
                        <option value="fixed">Fixed</option>
                        <option value="percentage">Percentage</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Value</label>
                    <input type="number" step="0.01" name="value" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Minimum Amount</label>
                    <input type="number" step="0.01" name="minimum_amount" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Expiry Date</label>
                    <input type="date" name="expiry_date" class="form-control">
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="status" value="1" checked class="form-check-input">
                    <label class="form-check-label">Active</label>
                </div>

                <button class="submit-btn">
                    Save Coupon
                </button>

            </form>

        </div>
    </div>
@endsection
