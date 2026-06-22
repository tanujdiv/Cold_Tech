<style>
    .form-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        overflow: hidden;
    }

    .form-header {
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: white;
        padding: 16px 20px;
        font-weight: 600;
        font-size: 18px;
    }

    .form-body {
        padding: 25px;
        background: #fff;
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

    .form-check {
        background: #f8fafc;
        padding: 12px 14px;
        border-radius: 12px;
    }

    .submit-btn {
        width: 100%;
        border: none;
        padding: 12px;
        border-radius: 12px;
        font-weight: 600;
        background: linear-gradient(135deg, #16a34a, #15803d);
        color: white;
        transition: .3s;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .form-body {
            padding: 16px;
        }
    }
</style>

<div class="form-card">

    <div class="form-header">
        Slider Details
    </div>

    <div class="form-body">

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" value="{{ old('title', $slider->title ?? '') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Subtitle</label>
            <textarea name="subtitle" class="form-control">{{ old('subtitle', $slider->subtitle ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Button Text</label>
            <input type="text" name="button_text" value="{{ old('button_text', $slider->button_text ?? '') }}"
                class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Button URL</label>
            <input type="text" name="button_url" value="{{ old('button_url', $slider->button_url ?? '') }}"
                class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $slider->sort_order ?? 0) }}"
                class="form-control">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="status" value="1" class="form-check-input" @checked(old('status', $slider->status ?? 1))>

            <label class="form-check-label">
                Active
            </label>
        </div>

        <button class="submit-btn">
            Save Slider
        </button>

    </div>

</div>
