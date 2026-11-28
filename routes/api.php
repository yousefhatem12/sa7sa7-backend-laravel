<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Sa7sa7Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->controller(AuthController::class)->group(function (): void {
    Route::post('/register', 'register');
    Route::post('/verify-otp', 'verifyOtp');
    Route::post('/resend-otp', 'resendOtp')->middleware('throttle:5,1');
    Route::post('/login', 'login');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/logout', 'logout');
        Route::get('/me', 'me');
    });
});

Route::controller(Sa7sa7Controller::class)->group(function (): void {
    Route::get('/home', 'home');
    Route::get('/pages/{slug}', 'page');

    Route::get('/modules', 'modules');
    Route::get('/modules/{slug}', 'module');

    Route::get('/features', 'features');
    Route::get('/solutions', 'solutions');
    Route::get('/sectors', 'sectors');
    Route::get('/pricing-plans', 'pricingPlans');
    Route::get('/tutorials', 'tutorials');
    Route::get('/settings', 'settings');

    Route::post('/contact-messages', 'storeContactMessage')
        ->middleware('throttle:10,1');
});
