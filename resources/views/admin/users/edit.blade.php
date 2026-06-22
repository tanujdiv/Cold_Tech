@extends('layouts.admin')

@section('content')
    <style>
        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 18px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .back-btn {
            padding: 10px 16px;
            border-radius: 12px;
            background: #0f172a;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            transition: .2s;
        }

        .back-btn:hover {
            background: #1e293b;
            color: #fff;
        }

        .card-modern {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
            overflow: hidden;
        }

        .card-header-modern {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff;
            padding: 14px 18px;
            font-weight: 600;
        }

        .card-body {
            padding: 22px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #334155;
        }

        .form-control {
            border-radius: 12px;
            padding: 10px 14px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            color: #fff;
            padding: 12px 18px;
            border-radius: 12px;
            font-weight: 600;
            width: 100%;
            transition: .2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .page-title {
                font-size: 22px;
            }

            .back-btn {
                width: 100%;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 20px;
            }
        }
    </style>

    <div class="container">

        <div class="top-bar">
            <h3 class="page-title">Change Role</h3>

            <a href="{{ route('users.index') }}" class="back-btn">
                ← Back
            </a>
        </div>

        <div class="card card-modern">
            <div class="card-header-modern">
                Update User Role
            </div>

            <div class="card-body">

                <form action="{{ route('users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">User</label>
                        <input type="text" class="form-control" value="{{ $user->name }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-control">
                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}" @selected($user->hasRole($role->name))>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button class="submit-btn">
                        Update Role
                    </button>
                </form>

            </div>
        </div>

    </div>
@endsection
