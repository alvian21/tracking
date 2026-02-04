<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::withCount('users')->latest()->get();
        return view('backend.groups.index', compact('groups'));
    }

    public function create()
    {
        return view('backend.groups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:groups,name',
            'description' => 'nullable|string',
        ]);

        Group::create($request->all());

        return redirect()->route('groups.index')->with('success', 'Group berhasil dibuat.');
    }

    public function edit(Group $group)
    {
        return view('backend.groups.edit', compact('group'));
    }

    public function update(Request $request, Group $group)
    {
        $request->validate([
            'name' => 'required|unique:groups,name,' . $group->id,
            'description' => 'nullable|string',
        ]);

        $group->update($request->all());

        return redirect()->route('groups.index')->with('success', 'Group berhasil diperbarui.');
    }

    public function destroy(Group $group)
    {
        if ($group->users()->count() > 0) {
            return redirect()->back()->with('error', 'Group tidak dapat dihapus karena masih memiliki user.');
        }

        $group->delete();

        return redirect()->route('groups.index')->with('success', 'Group berhasil dihapus.');
    }
}
