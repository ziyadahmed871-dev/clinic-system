<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
  /**
   * Register a new doctor
   */
  public function registerDoctor(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|email|unique:doctors,email',
      'password' => 'required|string|min:8|confirmed',
      'phone' => 'required|string',
      'specialization' => 'required|string|max:255',
      'license_number' => 'required|string|unique:doctors,license_number',
    ]);

    $doctor = Doctor::create([
      'name' => $validated['name'],
      'email' => $validated['email'],
      'password' => Hash::make($validated['password']),
      'phone' => $validated['phone'],
      'specialization' => $validated['specialization'],
      'license_number' => $validated['license_number'],
    ]);

    Auth::guard('doctor')->login($doctor);

    return redirect('/doctor/dashboard');
  }

  /**
   * Register a new patient
   */
  public function registerPatient(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|email|unique:patients,email',
      'password' => 'required|string|min:8|confirmed',
      'phone' => 'required|string',
      'date_of_birth' => 'required|date',
      'gender' => 'required|in:male,female,other',
    ]);

    $patient = Patient::create([
      'name' => $validated['name'],
      'email' => $validated['email'],
      'password' => Hash::make($validated['password']),
      'phone' => $validated['phone'],
      'date_of_birth' => $validated['date_of_birth'],
      'gender' => $validated['gender'],
    ]);

    Auth::guard('patient')->login($patient);

    return redirect('/patient/dashboard');
  }

  /**
   * Login a doctor
   */
  public function loginDoctor(Request $request)
  {
    $credentials = $request->validate([
      'email' => 'required|email',
      'password' => 'required|string',
    ]);

    if (Auth::guard('doctor')->attempt($credentials, $request->boolean('remember'))) {
      $request->session()->regenerate();
      return redirect('/doctor/dashboard');
    }

    throw ValidationException::withMessages([
      'email' => ['The provided credentials are invalid.'],
    ]);
  }

  /**
   * Login a patient
   */
  public function loginPatient(Request $request)
  {
    $credentials = $request->validate([
      'email' => 'required|email',
      'password' => 'required|string',
    ]);

    if (Auth::guard('patient')->attempt($credentials, $request->boolean('remember'))) {
      $request->session()->regenerate();
      return redirect('/patient/dashboard');
    }

    throw ValidationException::withMessages([
      'email' => ['The provided credentials are invalid.'],
    ]);
  }

  /**
   * Logout the authenticated user
   */
  public function logout(Request $request)
  {
    // Logout from all guards
    Auth::guard('doctor')->logout();
    Auth::guard('patient')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
  }
}
