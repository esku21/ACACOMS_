<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Public Registration and Login
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// All routes here require a valid Sanctum token
Route::middleware('auth:sanctum')->group(function () {
    
    // Admin 1 (Media Services)
    Route::middleware('can:viewAdmin1,App\Models\User')->group(function () {
        Route::get('/admin1/dashboard', function() { return response()->json(['msg' => 'Admin1 Portal']); });
    });

    // Admin 2 (Complaint Services)
    Route::middleware('can:viewAdmin2,App\Models\User')->group(function () {
        Route::get('/admin2/dashboard', function() { return response()->json(['msg' => 'Admin2 Portal']); });
    });

    // User (Citizen Services)
    Route::middleware('can:viewUser,App\Models\User')->group(function () {
        Route::get('/user/dashboard', function() { return response()->json(['msg' => 'User Portal']); });
    });
});