<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\GenreApiController;
use App\Http\Controllers\Api\V1\HallApiController;
use App\Http\Controllers\Api\V1\MovieApiController;
use App\Http\Controllers\Api\V1\OrderApiController;
use App\Http\Controllers\Api\V1\SalesReportApiController;
use App\Http\Controllers\Api\V1\SeatApiController;
use App\Http\Controllers\Api\V1\ShowtimeApiController;
use App\Http\Controllers\Api\V1\TicketApiController;
use App\Http\Controllers\HealthCheckController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthCheckController::class)->name('api.health');

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::apiResource('movies', MovieApiController::class)->only(['index', 'show']);
    Route::apiResource('genres', GenreApiController::class)->only(['index', 'show']);
    Route::apiResource('halls', HallApiController::class)->only(['index', 'show']);
    Route::apiResource('seats', SeatApiController::class)->only(['index', 'show']);
    Route::apiResource('showtimes', ShowtimeApiController::class)->only(['index', 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/reports/sales', SalesReportApiController::class)->name('reports.sales');

        Route::apiResource('movies', MovieApiController::class)->except(['index', 'show']);
        Route::apiResource('genres', GenreApiController::class)->except(['index', 'show']);
        Route::apiResource('halls', HallApiController::class)->except(['index', 'show']);
        Route::apiResource('seats', SeatApiController::class)->except(['index', 'show']);
        Route::apiResource('showtimes', ShowtimeApiController::class)->except(['index', 'show']);
        Route::apiResource('orders', OrderApiController::class);
        Route::post('orders/{order}/payment', [OrderApiController::class, 'pay'])->name('orders.pay');
        Route::apiResource('tickets', TicketApiController::class);
    });
});
