<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OnboardingController;

Route::post('/onboarding/register', [OnboardingController::class, 'register'])
    ->middleware('throttle:3,60'); // 3 attempts per 60 minutes

Route::post('/onboarding/kyc', [OnboardingController::class, 'kyc']);
Route::get('/onboarding/status/{user_id}', [OnboardingController::class, 'status']);


Route::middleware('jwt.auth')->group(function () {

    // Retailer only routes
    Route::middleware('role:retailer')->group(function () {
        Route::post('/stores', function () {
            return response()->json(['message' => 'Create store (Retailer access)']);
        });
        Route::put('/products/{id}', function ($id) {
            return response()->json(['message' => "Update product {$id} (Retailer access)"]);
        });
        Route::get('/orders', function (Request $request) {
            return response()->json(['message' => 'List orders (Retailer access) for store_id: ' . $request->query('store_id')]);
        });
    });

    // Delivery Partner only routes
    Route::middleware('role:delivery_partner')->group(function () {
        Route::get('/deliveries/available', function () {
            return response()->json(['message' => 'List available deliveries (Delivery Partner access)']);
        });
        Route::post('/deliveries/{id}/accept', function ($id) {
            return response()->json(['message' => "Accept delivery {$id} (Delivery Partner access)"]);
        });
    });

    // Customer only routes
    Route::middleware('role:customer')->group(function () {
        Route::post('/orders', function () {
            return response()->json(['message' => 'Place new order (Customer access)']);
        });
    });

    // Admin only routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/users', function () {
            return response()->json(['message' => 'List all users (Admin access)']);
        });
        Route::patch('/admin/subscriptions/{id}', function ($id) {
            return response()->json(['message' => "Update subscription {$id} (Admin access)"]);
        });
    });

});

