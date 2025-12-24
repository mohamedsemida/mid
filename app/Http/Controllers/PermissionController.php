<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    // List all permissions
    public function index()
    {
        $permissions = Permission::orderBy('name')->paginate(20);
        return view('admin.permissions.index', compact('permissions'));
    }

    // Store new permission
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:permissions',
            'description' => 'nullable|string',
        ]);

        Permission::create($validated);
        return redirect()->route('admin.permissions.index')->with('success', 'Permission created!');
    }

    // Update permission
    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|unique:permissions,name,' . $id,
            'description' => 'nullable|string',
        ]);

        $permission->update($validated);
        return redirect()->route('admin.permissions.index')->with('success', 'Permission updated!');
    }

    // Delete permission
    public function destroy($id)
    {
        Permission::findOrFail($id)->delete();
        return redirect()->route('admin.permissions.index')->with('success', 'Permission deleted!');
    }
}
