<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    // LIST ROLE
    public function index()
    {
        return Role::with('permissions')->get();
    }

    // CREATE ROLE
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:roles']);

        return Role::create(['name' => $request->name]);
    }

    // SHOW ROLE
    public function show($id)
    {
        return Role::with('permissions')->findOrFail($id);
    }

    // UPDATE ROLE
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $role->update(['name' => $request->name]);

        return response()->json($role);
    }

    // DELETE ROLE
    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        // Optional: check role exists and not assigned to user
        if ($role->users()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete role, users assigned to it'
            ], 400);
        }

        $role->delete();

        return response()->json(['message' => 'Role deleted']);
    }

    // ASSIGN PERMISSION TO ROLE
    public function givePermission(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $role->givePermissionTo($request->permission);

        return response()->json(['message' => 'Permission assigned']);
    }
}
