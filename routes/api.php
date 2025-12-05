<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PermissionsController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UserRoleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Protected
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Users CRUD
    Route::apiResource('users', UserController::class);

    // Roles CRUD
    Route::apiResource('roles', RoleController::class);

    // Assign Permission ke Role
    Route::post('/roles/{id}/permissions', [RoleController::class, 'givePermission']);

    // Permissions CRUD
    Route::apiResource('permissions', PermissionsController::class);

    // Assign role ke user
    Route::post('/users/{user}/roles', [UserRoleController::class, 'assignRole']);
    Route::delete('/users/{user}/roles', [UserRoleController::class, 'removeRole']);

    // Assign permission ke user
    Route::post('/users/{user}/permissions', [UserRoleController::class, 'givePermission']);
});
