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
            padding: 8px 14px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            transition: .3s;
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
            font-size: 18px;
        }

        .card-body-custom {
            padding: 25px;
        }

        .form-label {
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 12px;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
        }

        .img-preview {
            width: 200px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .form-check {
            background: #f8fafc;
            padding: 10px 12px;
            border-radius: 12px;
        }

        .submit-btn {
            width: 100%;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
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
                padding: 16px;
            }

            .img-preview {
                width: 100%;
                height: auto;
            }
        }
    </style>

    <div class="page-header">
        <h3 class="page-title">Edit Slider</h3>

        <a href="{{ route('sliders.index') }}" class="back-btn">
            ← Back
        </a>
    </div>

    <div class="card card-custom">

        <div class="card-header-custom">
            Update Slider Details
        </div>

        <div class="card-body-custom">

            <form action="{{ route('sliders.update', $slider) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="{{ $slider->title }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Subtitle</label>
                    <textarea name="subtitle" class="form-control">{{ $slider->subtitle }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    <img src="{{ asset('storage/' . $slider->image) }}" class="img-preview">
                </div>

                <div class="mb-3">
                    <label class="form-label">New Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Button Text</label>
                    <input type="text" name="button_text" value="{{ $slider->button_text }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Button URL</label>
                    <input type="text" name="button_url" value="{{ $slider->button_url }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $slider->sort_order }}" class="form-control">
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="status" class="form-check-input" {{ $slider->status ? 'checked' : '' }}>
                    <label class="form-check-label">Active</label>
                </div>

                <button class="submit-btn">
                    Update Slider
                </button>

            </form>

        </div>
    </div>
@endsection
