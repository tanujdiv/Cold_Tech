@extends('layouts.admin')

@section('content')
    <style>
        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 18px;
        }

        .card-modern {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        }

        .card-header-modern {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff;
            padding: 14px 18px;
            font-weight: 600;
        }

        .table thead th {
            background: #f1f5f9;
            color: #0f172a;
            font-weight: 600;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            white-space: nowrap;
        }

        .role-badge {
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            background: #e0f2fe;
            color: #0369a1;
            display: inline-block;
        }

        .action-btns {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .page-title {
                font-size: 22px;
                text-align: center;
            }

            .table {
                font-size: 13px;
            }

            .action-btns {
                flex-direction: column;
            }

            .action-btns a,
            .action-btns button {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 20px;
            }
        }
    </style>

    <div class="container">

        <h3 class="page-title">Users</h3>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card card-modern">
            <div class="card-header-modern">
                Users List
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="role-badge">
                                            {{ $user->getRoleNames()->first() ?? 'User' }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="action-btns">
                                            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('users.destroy', $user) }}" method="POST"
                                                onsubmit="return confirm('Delete User?')">
                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-danger btn-sm">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        No Users Found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>

    </div>
@endsection
