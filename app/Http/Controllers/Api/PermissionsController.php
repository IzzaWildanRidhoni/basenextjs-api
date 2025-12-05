<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionsController extends Controller
{
    public function index()
    {
        return Permission::all();
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:permissions']);

        return Permission::create(['name' => $request->name]);
    }

    public function show($id)
    {
        return Permission::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $permission->update(['name' => $request->name]);

        return response()->json($permission);
    }

    public function destroy($id)
    {
        Permission::findOrFail($id)->delete();

        return response()->json(['message' => 'Permission deleted']);
    }
}
