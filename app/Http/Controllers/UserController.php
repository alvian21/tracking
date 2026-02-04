<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Group;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['group', 'roles'])->latest()->get();
        return view('backend.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        $groups = Group::all();
        $roles = Role::all();
        return view('backend.users.edit', compact('user', 'groups', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'group_id' => 'nullable|exists:groups,id',
            'role' => 'required|exists:roles,name',
        ]);

        $user->group_id = $request->group_id;
        $user->save();

        $user->syncRoles([$request->role]);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }
}
