<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    // Assign role ke user
    public function assignRole(Request $request, User $user)
    {
        $user->assignRole($request->role);

        return response()->json(['message' => 'Role assigned']);
    }

    // Revoke role
    public function removeRole(Request $request, User $user)
    {
        $user->removeRole($request->role);

        return response()->json(['message' => 'Role removed']);
    }

    // Give permission to user
    public function givePermission(Request $request, User $user)
    {
        $user->givePermissionTo($request->permission);

        return response()->json(['message' => 'Permission added']);
    }
}
