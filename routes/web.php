<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Participant\CertificateController;
use App\Http\Controllers\Organizer\RegistrationController as OrganizerRegistrationController;
use App\Http\Controllers\Organizer\PaymentController as OrganizerPaymentController;
use App\Http\Controllers\Participant\PaymentController as ParticipantPaymentController;
use App\Http\Controllers\Participant\RegistrationController;
use App\Http\Controllers\Participant\EventController as ParticipantEventController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Organizer\EventController;
use App\Http\Middleware\VerifiedOrganizerMiddleware;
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
Route::get('/admin/dashboard', [
    DashboardController::class,
    'index'
])->middleware(RoleMiddleware::class . ':admin')
  ->name('admin.dashboard');

// Dashboard penyelenggara
Route::get('/organizer/dashboard', [
    DashboardController::class,
    'index'
])->middleware(RoleMiddleware::class . ':organizer')
  ->name('organizer.dashboard');

// Dashboard peserta
Route::get('/participant/dashboard', [
    DashboardController::class,
    'index'
])->middleware(RoleMiddleware::class . ':participant')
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

// Manajemen event oleh penyelenggara terverifikasi
Route::prefix('organizer')
    ->name('organizer.')
    ->middleware([
        RoleMiddleware::class . ':organizer',
        VerifiedOrganizerMiddleware::class
    ])
    ->group(function () {

        // CRUD event
        Route::resource('events', EventController::class);

        Route::patch('/events/{id}/submit', [
            EventController::class, 'submit'
        ])->name('events.submit');

        // Verifikasi pembayaran peserta
        Route::get('/payments', [
            OrganizerPaymentController::class,
            'index'
        ])->name('payments.index');

        Route::get('/payments/{id}/proof', [
            OrganizerPaymentController::class,
            'proof'
        ])->whereNumber('id')->name('payments.proof');

        Route::patch('/payments/{id}/review', [
            OrganizerPaymentController::class,
            'review'
        ])->whereNumber('id')->name('payments.review');

        // Kelola peserta dan presensi
        Route::get('/events/{eventId}/registrations', [
            OrganizerRegistrationController::class,
            'index'
        ])->whereNumber('eventId')->name('registrations.index');

        Route::patch('/registrations/{id}/attendance', [
            OrganizerRegistrationController::class,
            'attendance'
        ])->whereNumber('id')->name('registrations.attendance');
        // Penyelesaian event dan penerbitan sertifikat
Route::patch('/events/{eventId}/complete', [
    OrganizerRegistrationController::class,
    'complete'
])->whereNumber('eventId')->name('events.complete');

    });

// Persetujuan dan publikasi event oleh admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(RoleMiddleware::class . ':admin')
    ->group(function () {

        Route::get('/events', [
            AdminEventController::class, 'index'
        ])->name('events.index');

        Route::patch('/events/{id}/review', [
            AdminEventController::class, 'review'
        ])->name('events.review');

        Route::patch('/events/{id}/publish', [
            AdminEventController::class, 'publish'
        ])->name('events.publish');

    });

// Katalog event peserta
Route::prefix('participant')
    ->name('participant.')
    ->middleware(RoleMiddleware::class . ':participant')
    ->group(function () {

        Route::get('/events', [
            ParticipantEventController::class, 'index'
        ])->name('events.index');

        Route::get('/events/data', [
            ParticipantEventController::class, 'data'
        ])->name('events.data');

        Route::get('/events/{id}', [
            ParticipantEventController::class, 'show'
        ])->whereNumber('id')
          ->name('events.show');

    });

// Pendaftaran dan tiket peserta
Route::prefix('participant')
    ->name('participant.')
    ->middleware(RoleMiddleware::class . ':participant')
    ->group(function () {

        Route::get('/registrations', [
            RegistrationController::class, 'index'
        ])->name('registrations.index');

        Route::post('/events/{eventId}/register', [
            RegistrationController::class, 'store'
        ])->whereNumber('eventId')
          ->name('events.register');

        Route::get('/registrations/{id}', [
            RegistrationController::class, 'show'
        ])->whereNumber('id')
          ->name('registrations.show');

    });

// Pembayaran event oleh peserta
Route::prefix('participant')
    ->name('participant.')
    ->middleware(RoleMiddleware::class . ':participant')
    ->group(function () {

        Route::post('/registrations/{id}/payment', [
            ParticipantPaymentController::class,
            'store'
        ])->whereNumber('id')->name('payments.store');

    });

    // Sertifikat peserta
Route::prefix('participant')
    ->name('participant.')
    ->middleware(RoleMiddleware::class . ':participant')
    ->group(function () {

        Route::get('/certificates', [
            CertificateController::class,
            'index'
        ])->name('certificates.index');

        Route::get('/certificates/{id}/download', [
            CertificateController::class,
            'download'
        ])->whereNumber('id')->name('certificates.download');

    });