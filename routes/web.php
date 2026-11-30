<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\DiagnosticController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\GenreController;
use App\Http\Controllers\Web\HallController;
use App\Http\Controllers\Web\MovieController;
use App\Http\Controllers\Web\OrderController;
use App\Http\Controllers\Web\SeatController;
use App\Http\Controllers\Web\ShowtimeController;
use App\Http\Controllers\Web\TicketController;
use App\Http\Controllers\Web\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/about', AboutController::class)->name('about');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::resource('movies', MovieController::class)->except(['index', 'show']);
    Route::resource('genres', GenreController::class)->except(['index', 'show']);
    Route::resource('halls', HallController::class)->except(['index', 'show']);
    Route::resource('seats', SeatController::class)->except(['index', 'show']);
    Route::resource('showtimes', ShowtimeController::class)->except(['index', 'show']);
    Route::resource('orders', OrderController::class);
    Route::post('orders/{order}/payment', [OrderController::class, 'pay'])->name('orders.pay');
    Route::resource('tickets', TicketController::class);
    Route::resource('users', UserController::class)->except(['show']);

    Route::get('/debug/sentry', DiagnosticController::class)->name('debug.sentry');
});

Route::resource('movies', MovieController::class)->only(['index', 'show']);
Route::resource('genres', GenreController::class)->only(['index']);
Route::resource('halls', HallController::class)->only(['index', 'show']);
Route::resource('seats', SeatController::class)->only(['index']);
Route::resource('showtimes', ShowtimeController::class)->only(['index', 'show']);
