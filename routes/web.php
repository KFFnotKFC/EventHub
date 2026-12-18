<?php

use App\Http\Controllers\Admin\OrganizerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Middleware\RoleMiddleware;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Login dan registrasi
Route::middleware('guest')->group(function () {

    Route::get('/login/{role}', [
        AuthController::class, 'showLogin'
    ])->name('role.login');

    Route::post('/login/{role}', [
        AuthController::class, 'login'
    ])->middleware('throttle:5,1')
      ->name('role.login.submit');

    // Registrasi peserta
    Route::get('/register', [
        RegisterController::class, 'showParticipant'
    ])->name('register.participant');

    Route::post('/register', [
        RegisterController::class, 'registerParticipant'
    ])->middleware('throttle:5,1')
      ->name('register.participant.submit');

    // Registrasi penyelenggara
    Route::get('/register/organizer', [
        RegisterController::class, 'showOrganizer'
    ])->name('register.organizer');

    Route::post('/register/organizer', [
        RegisterController::class, 'registerOrganizer'
    ])->middleware('throttle:5,1')
      ->name('register.organizer.submit');
});

// Redirect login
Route::get('/login', function () {
    return redirect()->route('home');
})->name('login');

// Redirect dashboard sesuai role
Route::get('/dashboard', function () {
    return redirect()->route(
        auth()->user()->role . '.dashboard'
    );
})->middleware('auth')->name('dashboard');

// Dashboard administrator
Route::get('/admin/dashboard', function () {
    return view('dashboard.index');
})->middleware(RoleMiddleware::class . ':admin')
  ->name('admin.dashboard');

// Dashboard penyelenggara
Route::get('/organizer/dashboard', function () {
    return view('dashboard.index');
})->middleware(RoleMiddleware::class . ':organizer')
  ->name('organizer.dashboard');

// Dashboard peserta
Route::get('/participant/dashboard', function () {
    return view('dashboard.index');
})->middleware(RoleMiddleware::class . ':participant')
  ->name('participant.dashboard');

// Logout
Route::post('/logout', [
    AuthController::class, 'logout'
])->middleware('auth')->name('logout');

// Manajemen penyelenggara oleh administrator
Route::prefix('admin')
    ->middleware(RoleMiddleware::class . ':admin')
    ->group(function () {

        Route::get('/organizers', [
            OrganizerController::class, 'index'
        ])->name('admin.organizers.index');

        Route::patch('/organizers/{id}/verify', [
            OrganizerController::class, 'verify'
        ])->name('admin.organizers.verify');

    });