<?php

/**
 * API Routes Configuration
 *
 * This file defines all API routes for the clinic system.
 * Routes are organized into separate groups for Doctor and Patient APIs
 * with their respective authentication guards.
 *
 * Guards:
 * - doctor_api: Token-based authentication for doctors
 * - patient_api: Token-based authentication for patients
 *
 * TODO: After installing Laravel Sanctum, update guards to use 'sanctum' with middleware
 */

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\DoctorAuthController;
use App\Http\Controllers\Auth\PatientAuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ScanSubmissionController;
use App\Http\Controllers\MessageController;

// Health check endpoint (no auth required)
Route::get('/health', function () {
  return response()->json(['status' => 'ok']);
});

// ==================== DOCTOR AUTHENTICATION ====================
Route::prefix('auth/doctor')->group(function () {
  // Public routes (no authentication required)
  Route::post('/register', [DoctorAuthController::class, 'register'])->name('doctor.register');
  Route::post('/login', [DoctorAuthController::class, 'login'])->name('doctor.login');

  // Protected routes (doctor_api guard required)
  Route::middleware('auth:doctor_api')->group(function () {
    Route::post('/logout', [DoctorAuthController::class, 'logout'])->name('doctor.logout');
    Route::get('/profile', [DoctorAuthController::class, 'profile'])->name('doctor.profile');
  });
});

// ==================== PATIENT AUTHENTICATION ====================
Route::prefix('auth/patient')->group(function () {
  // Public routes (no authentication required)
  Route::post('/register', [PatientAuthController::class, 'register'])->name('patient.register');
  Route::post('/login', [PatientAuthController::class, 'login'])->name('patient.login');

  // Protected routes (patient_api guard required)
  Route::middleware('auth:patient_api')->group(function () {
    Route::post('/logout', [PatientAuthController::class, 'logout'])->name('patient.logout');
    Route::get('/profile', [PatientAuthController::class, 'profile'])->name('patient.profile');
  });
});

// ==================== DOCTOR API ROUTES ====================
Route::middleware('auth:doctor_api')->prefix('doctor')->group(function () {
  // Appointments
  Route::get('/appointments', [AppointmentController::class, 'doctorIndex'])->name('doctor.appointments.index');
  Route::post('/appointments', [AppointmentController::class, 'store'])->name('doctor.appointments.store');
  Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('doctor.appointments.show');
  Route::put('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('doctor.appointments.status');
  Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('doctor.appointments.destroy');

  // Prescriptions
  Route::post('/prescriptions', [PrescriptionController::class, 'store'])->name('doctor.prescriptions.store');
  Route::get('/prescriptions', [PrescriptionController::class, 'doctorIndex'])->name('doctor.prescriptions.index');
  Route::get('/prescriptions/{prescription}', [PrescriptionController::class, 'show'])->name('doctor.prescriptions.show');
  Route::put('/prescriptions/{prescription}', [PrescriptionController::class, 'update'])->name('doctor.prescriptions.update');
  Route::delete('/prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->name('doctor.prescriptions.destroy');

  // Messages
  Route::post('/messages/send', [MessageController::class, 'send'])->name('doctor.messages.send');
  Route::get('/appointments/{appointment}/messages', [MessageController::class, 'index'])->name('doctor.messages.index');
});

// ==================== PATIENT API ROUTES ====================
Route::middleware('auth:patient_api')->prefix('patient')->group(function () {
  // Appointments
  Route::get('/appointments', [AppointmentController::class, 'patientIndex'])->name('patient.appointments.index');
  Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('patient.appointments.show');

  // Scan Submissions
  Route::post('/scans', [ScanSubmissionController::class, 'store'])->name('patient.scans.store');
  Route::get('/scans', [ScanSubmissionController::class, 'index'])->name('patient.scans.index');
  Route::get('/scans/{scan}', [ScanSubmissionController::class, 'show'])->name('patient.scans.show');

  // Messages
  Route::post('/messages/send', [MessageController::class, 'send'])->name('patient.messages.send');
  Route::get('/appointments/{appointment}/messages', [MessageController::class, 'index'])->name('patient.messages.index');
});
