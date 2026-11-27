<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\RoleMiddleware;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {

    Route::get('/login/{role}', [
        AuthController::class,
        'showLogin'
    ])->name('role.login');

    Route::post('/login/{role}', [
        AuthController::class,
        'login'
    ])->middleware('throttle:5,1')
      ->name('role.login.submit');

});

Route::get('/login', function () {
    return redirect()->route('home');
})->name('login');

Route::get('/dashboard', function () {
    return redirect()->route(auth()->user()->role . '.dashboard');
})->middleware('auth')->name('dashboard');

Route::get('/admin/dashboard', function () {
    return view('dashboard.index');
})->middleware(RoleMiddleware::class . ':admin')
  ->name('admin.dashboard');

Route::get('/organizer/dashboard', function () {
    return view('dashboard.index');
})->middleware(RoleMiddleware::class . ':organizer')
  ->name('organizer.dashboard');

Route::get('/participant/dashboard', function () {
    return view('dashboard.index');
})->middleware(RoleMiddleware::class . ':participant')
  ->name('participant.dashboard');

Route::post('/logout', [
    AuthController::class,
    'logout'
])->middleware('auth')->name('logout');
