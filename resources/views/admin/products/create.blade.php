@extends('layouts.admin')

@section('content')
    <style>
        .page-title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 24px;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .product-card {
            background: white;
            border: none;
            border-radius: 24px;
            padding: 28px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .08);
        }

        .form-label {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select,
        textarea {
            border-radius: 14px;
            min-height: 50px;
            border: 1px solid #dbe2ea;
            padding: 12px 16px;
            transition: .3s;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-control:focus,
        .form-select:focus,
        textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .12);
        }

        .save-btn {
            border: none;
            padding: 14px 26px;
            border-radius: 14px;
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: white;
            font-weight: 700;
            transition: .3s;
        }

        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(34, 197, 94, .25);
        }

        .error-box {
            border-radius: 18px;
            border: none;
            box-shadow: 0 8px 20px rgba(239, 68, 68, .15);
        }

        /* Tablet */
        @media (max-width: 992px) {
            .page-title {
                font-size: 28px;
            }
        }

        /* Mobile */
        @media (max-width: 768px) {
            .product-card {
                padding: 20px;
                border-radius: 18px;
            }

            .page-title {
                font-size: 24px;
                text-align: center;
            }

            .save-btn {
                width: 100%;
            }
        }

        /* Small Mobile */
        @media (max-width: 480px) {
            .page-title {
                font-size: 20px;
            }

            .form-control,
            .form-select,
            textarea {
                min-height: 46px;
                font-size: 14px;
            }
        }
    </style>

    <h3 class="page-title">Add Product</h3>

    @if ($errors->any())
        <div class="alert alert-danger error-box">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card product-card">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-lg-6 mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-6 mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control">
                </div>

                <div class="col-lg-6 mb-3">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" class="form-control">
                </div>

                <div class="col-lg-6 mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" step="0.01" name="price" class="form-control">
                </div>

                <div class="col-lg-6 mb-3">
                    <label class="form-label">Sale Price</label>
                    <input type="number" step="0.01" name="sale_price" class="form-control">
                </div>

                <div class="col-lg-6 mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" class="form-control">
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Short Description</label>
                    <textarea name="short_description" class="form-control"></textarea>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>

                <hr>
                <h4>Product Buttons</h4>

                <div id="button-wrapper"></div>

                <button type="button" class="btn btn-primary mb-3" onclick="addButtonRow()">
                    Add Button
                </button>


                <div class="col-12 mb-4">
                    <label class="form-label">Product Images</label>
                    <input type="file" name="images[]" multiple class="form-control">
                </div>

                <div class="col-12">
                    <button class="save-btn">
                        <i class="bi bi-check-circle me-2"></i>
                        Save Product
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        function addButtonRow() {
            let html = `
    <div class="row mb-3 button-row">
        <div class="col-md-5">
            <input type="text" name="button_name[]" class="form-control" placeholder="Button Name">
        </div>

        <div class="col-md-5">
            <select name="target_product_id[]" class="form-control">
                <option value="">Select Product</option>

                @foreach ($allProducts as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button type="button" class="btn btn-danger w-100" onclick="this.parentElement.parentElement.remove()">
                Delete
            </button>
        </div>
    </div>
    `;

            document.getElementById('button-wrapper').insertAdjacentHTML('beforeend', html);
        }
    </script>
@endsection
