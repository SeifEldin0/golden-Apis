<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('Auth')->group(function () {
    Route::post('register', [RegisteredUserController::class, 'store'])
        ->middleware('guest');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('guest');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->middleware('guest');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->middleware('auth:sanctum');
});

Route::get('Product/category/{id}', [ProductController::class, 'byCategory']);
Route::apiResource('Category', CategoryController::class)
    ->only(['index', 'show'])
    ->parameters(['Category' => 'category']);
Route::apiResource('Product', ProductController::class)
    ->only(['index', 'show'])
    ->parameters(['Product' => 'product']);
Route::apiResource('Review', ReviewController::class)
    ->only(['index', 'show', 'store'])
    ->parameters(['Review' => 'review']);

Route::post('Reservation', [ReservationController::class, 'store']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('Profile', [ProfileController::class, 'show']);
    Route::patch('Profile', [ProfileController::class, 'update']);
    Route::get('Profile/reservations', [ReservationController::class, 'mine']);

    Route::middleware('role:Admin')->group(function () {
        Route::apiResource('Category', CategoryController::class)
            ->only(['store', 'update', 'destroy'])
            ->parameters(['Category' => 'category']);

        Route::apiResource('Product', ProductController::class)
            ->only(['store', 'update', 'destroy'])
            ->parameters(['Product' => 'product']);

        Route::apiResource('Reservation', ReservationController::class)
            ->only(['index', 'show'])
            ->parameters(['Reservation' => 'reservation']);
        Route::patch('Reservation/{reservation}/status', [ReservationController::class, 'updateStatus']);

        Route::apiResource('Review', ReviewController::class)
            ->only(['destroy'])
            ->parameters(['Review' => 'review']);

        Route::apiResource('Customer', CustomerController::class)
            ->only(['index', 'show', 'store'])
            ->parameters(['Customer' => 'customer']);
        Route::get('Customer/search/{phone}', [CustomerController::class, 'search']);

        Route::apiResource('Order', OrderController::class)
            ->only(['index', 'show'])
            ->parameters(['Order' => 'order']);
        Route::patch('Order/{order}/status', [OrderController::class, 'updateStatus']);

        Route::delete(
            'products/media/{media}',
            [ProductController::class, 'deleteMedia']
        );
    });
});
