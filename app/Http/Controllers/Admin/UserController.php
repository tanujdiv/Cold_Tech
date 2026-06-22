<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()
            ->paginate(20);

        return view(
            'admin.users.index',
            compact('users')
        );
    }

    public function edit(User $user)
    {
        $roles = Role::all();

        return view(
            'admin.users.edit',
            compact(
                'user',
                'roles'
            )
        );
    }

    public function update(
        Request $request,
        User $user
    ) {
        $request->validate([
            'role' => 'required'
        ]);

        $user->syncRoles([
            $request->role
        ]);

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'Role Updated'
            );
    }

    public function destroy(User $user)
    {
        if ($user->id == auth()->id()) {

            return back()->with(
                'error',
                'You cannot delete yourself'
            );
        }

        $user->delete();

        return back()->with(
            'success',
            'User Deleted'
        );
    }
}