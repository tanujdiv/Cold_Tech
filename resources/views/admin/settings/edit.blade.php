@extends('layouts.admin')

@section('content')
    <style>
        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 20px;
        }

        .settings-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            overflow: hidden;
        }

        .settings-header {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff;
            padding: 18px 22px;
            font-size: 18px;
            font-weight: 600;
        }

        .settings-body {
            padding: 25px;
            background: #fff;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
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

        textarea.form-control {
            min-height: 110px;
        }

        .img-preview {
            border-radius: 12px;
            margin-top: 10px;
            border: 1px solid #e2e8f0;
        }

        .submit-btn {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            padding: 12px 22px;
            border-radius: 12px;
            color: #fff;
            font-weight: 600;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            margin-top: 25px;
            margin-bottom: 15px;
            color: #0f172a;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 22px;
            }

            .settings-body {
                padding: 16px;
            }
        }
    </style>

    <h3 class="page-title">Website Settings</h3>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card settings-card">
        <div class="settings-header">
            General Settings
        </div>

        <div class="settings-body">

            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Site Name</label>
                    <input type="text" name="site_name" value="{{ $setting->site_name }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Logo</label>
                    <input type="file" name="logo" class="form-control">

                    @if ($setting->logo)
                        <img src="{{ asset('storage/' . $setting->logo) }}" width="140" class="img-preview mt-2">
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Hero Title</label>
                    <input type="text" name="hero_title" value="{{ $setting->hero_title }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Hero Subtitle</label>
                    <textarea name="hero_subtitle" class="form-control">{{ $setting->hero_subtitle }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Hero Button URL</label>
                    <input type="text" name="hero_button_url" value="{{ $setting->hero_button_url }}"
                        class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Hero Image</label>
                    <input type="file" name="hero_image" class="form-control">

                    @if ($setting->hero_image)
                        <img src="{{ asset('storage/' . $setting->hero_image) }}" width="220" class="img-preview mt-2">
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Footer Text</label>
                    <textarea name="footer_text" class="form-control">{{ $setting->footer_text }}</textarea>
                </div>

                <div class="section-title">Payment Settings</div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="cod_enabled" value="1" id="cod_enabled"
                        {{ $setting->cod_enabled ? 'checked' : '' }}>
                    <label class="form-check-label" for="cod_enabled">
                        Enable Cash on Delivery (COD)
                    </label>
                </div>

                <div class="section-title">Contact / Social Info</div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" value="{{ $setting->phone }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ $setting->email }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">WhatsApp</label>
                    <input type="text" name="whatsapp" value="{{ $setting->whatsapp }}" class="form-control">
                </div>

                <button class="submit-btn">
                    Save Settings
                </button>

            </form>

        </div>
    </div>
@endsection
