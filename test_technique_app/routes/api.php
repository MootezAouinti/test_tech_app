<?php

use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login',    [AuthenticatedSessionController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);
    Route::get('/user', fn (\Illuminate\Http\Request $r) => $r->user());

    // Customers
    Route::get   ('/customers',                     [CustomerController::class, 'index']);
    Route::post  ('/customers',                     [CustomerController::class, 'store']);
    Route::get   ('/customers/{customer_id}',       [CustomerController::class, 'show'])->whereNumber('customer_id');
    Route::put   ('/customers/{customer_id}',       [CustomerController::class, 'update'])->whereNumber('customer_id');
    Route::delete('/customers/{customer_id}',       [CustomerController::class, 'destroy'])->whereNumber('customer_id');

    // Services
    Route::get   ('/services',                      [ServiceController::class, 'index']);
    Route::post  ('/services',                      [ServiceController::class, 'store']);
    Route::get   ('/services/{service_id}',         [ServiceController::class, 'show'])->whereNumber('service_id');
    Route::put   ('/services/{service_id}',         [ServiceController::class, 'update'])->whereNumber('service_id');
    Route::delete('/services/{service_id}',         [ServiceController::class, 'destroy'])->whereNumber('service_id');

    // Services of a customer
    Route::get   ('/customers/{customer_id}/services', [ServiceController::class, 'byCustomer'])->whereNumber('customer_id');
});
