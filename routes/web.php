<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Models\Doctor;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => true,
    ]);
})->name('home');

// ==================== AUTH ROUTES ====================
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return Inertia::render('auth/Login');
    })->name('login');

    Route::get('/register', function () {
        return Inertia::render('auth/Register');
    })->name('register');
});

// Auth POST routes (form submissions)
Route::post('/register/doctor', [AuthController::class, 'registerDoctor'])->middleware('guest');
Route::post('/register/patient', [AuthController::class, 'registerPatient'])->middleware('guest');
Route::post('/login/doctor', [AuthController::class, 'loginDoctor'])->middleware('guest');
Route::post('/login/patient', [AuthController::class, 'loginPatient'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:doctor,patient')->name('logout');

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware('auth:doctor,patient')->group(function () {
    // Generic dashboard redirect based on user role
    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user instanceof Doctor) {
            return redirect('/doctor/dashboard');
        }
        return redirect('/patient/dashboard');
    })->name('dashboard');
    // Doctor Routes
    Route::prefix('doctor')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'doctorDashboard'])->name('doctor.dashboard');
        Route::get('/appointments', function () {
            return Inertia::render('doctor/appointments/List');
        })->name('doctor.appointments');
        Route::get('/appointments/create', function () {
            return Inertia::render('doctor/appointments/Create');
        })->name('doctor.appointments.create');
        Route::get('/appointments/{id}', function ($id) {
            return Inertia::render('doctor/appointments/Details', ['id' => $id]);
        })->name('doctor.appointments.show');
        Route::get('/appointments/{id}/edit', function ($id) {
            return Inertia::render('doctor/appointments/Edit', ['id' => $id]);
        })->name('doctor.appointments.edit');

        Route::get('/prescriptions', function () {
            return Inertia::render('doctor/prescriptions/List');
        })->name('doctor.prescriptions');
        Route::get('/prescriptions/create', function () {
            return Inertia::render('doctor/prescriptions/Create');
        })->name('doctor.prescriptions.create');
        Route::get('/prescriptions/{id}', function ($id) {
            return Inertia::render('doctor/prescriptions/Details', ['id' => $id]);
        })->name('doctor.prescriptions.show');
        Route::get('/prescriptions/{id}/edit', function ($id) {
            return Inertia::render('doctor/prescriptions/Edit', ['id' => $id]);
        })->name('doctor.prescriptions.edit');

        Route::get('/messages', function () {
            return Inertia::render('doctor/Messages');
        })->name('doctor.messages');
    });

    // Patient Routes
    Route::prefix('patient')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'patientDashboard'])->name('patient.dashboard');
        Route::get('/appointments', function () {
            return Inertia::render('patient/appointments/List');
        })->name('patient.appointments');
        Route::get('/appointments/{id}', function ($id) {
            return Inertia::render('patient/appointments/Details', ['id' => $id]);
        })->name('patient.appointments.show');

        Route::get('/prescriptions', function () {
            return Inertia::render('patient/prescriptions/List');
        })->name('patient.prescriptions');
        Route::get('/prescriptions/{id}', function ($id) {
            return Inertia::render('patient/prescriptions/Details', ['id' => $id]);
        })->name('patient.prescriptions.show');

        Route::get('/scans', function () {
            return Inertia::render('patient/scans/List');
        })->name('patient.scans');
        Route::get('/scans/upload', function () {
            return Inertia::render('patient/scans/Upload');
        })->name('patient.scans.upload');
        Route::get('/scans/{id}', function ($id) {
            return Inertia::render('patient/scans/Details', ['id' => $id]);
        })->name('patient.scans.show');

        Route::get('/messages', function () {
            return Inertia::render('patient/Messages');
        })->name('patient.messages');
    });

    // Shared Routes
    Route::get('/profile', function () {
        return Inertia::render('Profile');
    })->name('profile');
    Route::get('/settings', function () {
        return Inertia::render('Settings');
    })->name('settings');
});

require __DIR__ . '/settings.php';
