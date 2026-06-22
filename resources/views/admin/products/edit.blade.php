@extends('layouts.admin')

@section('content')
    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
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
            padding: 12px 18px;
            border-radius: 14px;
            background: linear-gradient(135deg, #334155, #0f172a);
            color: white;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: .3s;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            color: white;
        }

        .custom-card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
            overflow: hidden;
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
            margin-bottom: 8px;
            color: #334155;
        }

        .form-control,
        .form-select {
            border-radius: 14px;
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
            border-color: #2563eb;
        }

        textarea.form-control {
            min-height: 120px;
        }

        .check-box-wrap {
            background: #f8fafc;
            border-radius: 14px;
            padding: 14px 16px;
        }

        .submit-btn {
            border: none;
            padding: 14px 26px;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-weight: 600;
            transition: .3s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        .image-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .image-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .delete-btn {
            width: 100%;
            border-radius: 0;
        }

        @media (max-width: 992px) {
            .page-title {
                font-size: 28px;
            }

            .card-body-custom {
                padding: 22px;
            }
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: stretch;
            }

            .back-btn,
            .submit-btn {
                width: 100%;
                justify-content: center;
            }

            .page-title {
                font-size: 24px;
                text-align: center;
            }

            .card-body-custom {
                padding: 16px;
            }

            .product-image {
                height: 180px;
            }
        }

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

    <div class="page-header">
        <a href="{{ route('products.index') }}" class="back-btn">
            <i class="bi bi-arrow-left"></i>
            Back
        </a>

        <h3 class="page-title">Edit Product</h3>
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
            Update Product Details
        </div>

        <div class="card-body-custom">
            <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" value="{{ $product->name }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" value="{{ $product->sku }}" class="form-control">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" name="price" value="{{ $product->price }}"
                            class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sale Price</label>
                        <input type="number" step="0.01" name="sale_price" value="{{ $product->sale_price }}"
                            class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" value="{{ $product->stock }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Short Description</label>
                    <textarea name="short_description" class="form-control">{{ $product->short_description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control">{{ $product->description }}</textarea>
                </div>

                <hr>
                <h4 class="mb-3">Product Buttons</h4>

                <div id="button-wrapper">

                    @foreach ($product->buttons as $button)
                        <div class="row mb-3 button-row">
                            <div class="col-md-5">
                                <input type="text" name="button_name[]" value="{{ $button->button_name }}"
                                    class="form-control" placeholder="Button Name">
                            </div>

                            <div class="col-md-5">
                                <select name="target_product_id[]" class="form-control">
                                    <option value="">Select Product</option>

                                    @foreach ($allProducts as $p)
                                        <option value="{{ $p->id }}"
                                            {{ $button->target_product_id == $p->id ? 'selected' : '' }}>
                                            {{ $p->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger w-100" onclick="removeRow(this)">
                                    Delete
                                </button>
                            </div>
                        </div>
                    @endforeach

                </div>

                <button type="button" class="btn btn-primary mb-3" onclick="addButtonRow()">
                    Add Button
                </button>

                <div class="check-box-wrap mb-3">
                    <div class="form-check mb-2">
                        <input type="checkbox" name="featured" value="1" class="form-check-input"
                            {{ $product->featured ? 'checked' : '' }}>
                        <label class="form-check-label">Featured Product</label>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" name="status" value="1" class="form-check-input"
                            {{ $product->status ? 'checked' : '' }}>
                        <label class="form-check-label">Active Product</label>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Add More Images</label>
                    <input type="file" name="images[]" multiple class="form-control">
                </div>

                <button type="submit" class="submit-btn">
                    Update Product
                </button>
            </form>
        </div>
    </div>

    <div class="mt-5">
        <h4 class="fw-bold mb-4">Current Images</h4>

        <div class="row">
            @forelse($product->images as $image)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card image-card">
                        <img src="{{ asset('storage/products/' . $image->image) }}" class="product-image">

                        <form action="{{ route('product.images.delete', $image->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger delete-btn">
                                Delete Image
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-secondary text-center">
                        No Images Found
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        function removeRow(btn) {
            btn.closest('.button-row').remove();
        }

        function addButtonRow() {
            let html = `
    <div class="row mb-3 button-row">
        <div class="col-md-5">
            <input
                type="text"
                name="button_name[]"
                class="form-control"
                placeholder="Button Name">
        </div>

        <div class="col-md-5">
            <select name="target_product_id[]" class="form-control">
                <option value="">Select Product</option>

                @foreach ($allProducts as $p)
                    <option value="{{ $p->id }}">
                        {{ $p->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button
                type="button"
                class="btn btn-danger w-100"
                onclick="removeRow(this)">
                Delete
            </button>
        </div>
    </div>
    `;

            document
                .getElementById('button-wrapper')
                .insertAdjacentHTML('beforeend', html);
        }
    </script>
@endsection
