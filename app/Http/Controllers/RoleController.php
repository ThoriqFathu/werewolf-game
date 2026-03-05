<?php
namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::orderBy('name')->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|unique:roles,name',
            'description' => 'nullable|string',
        ]);

        Role::create([
            'code'        => $request->name,
            'name'        => $request->name,
            'description' => $request->description,
            'is_active'   => $request->has('is_active'),
        ]);

        return redirect('/roles')->with('success', 'Role berhasil ditambahkan');
    }

    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name'        => 'required|unique:roles,name,' . $role->id,
            'description' => 'nullable|string',
        ]);
        // dd($request->has('is_active'));
        $role->update([
            'name'        => $request->name,
            'description' => $request->description,
            'is_active'   => $request->has('is_active'),
        ]);

        return redirect('/roles')->with('success', 'Role berhasil diupdate');
    }

    public function destroy(Role $role)
    {
        // Optional safety check
        if ($role->playerRoles()->exists()) {
            return back()->withErrors('Role sedang digunakan dalam game');
        }

        $role->delete();
        return back()->with('success', 'Role berhasil dihapus');
    }
}
