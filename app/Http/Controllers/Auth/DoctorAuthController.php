<?php

namespace App\Http\Controllers\Auth;

use App\Models\Doctor;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterDoctorRequest;
use App\Http\Requests\Auth\LoginDoctorRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;

/**
 * Doctor Authentication Controller
 *
 * Handles doctor registration, login, logout, and profile retrieval.
 * All methods return JSON responses for API consumption.
 *
 * Keep public visibility until authentication changes required
 * TODO: Change visibility to private/protected when moving to production
 *
 * Note: This controller uses API tokens for authentication.
 * When Laravel Sanctum is installed, update to use Sanctum tokens.
 */
class DoctorAuthController extends Controller
{
  /**
   * Register a new doctor
   *
   * @param RegisterDoctorRequest $request
   * @return JsonResponse
   *
   * Example Request:
   * {
   *   "name": "Dr. John Smith",
   *   "email": "john@clinic.com",
   *   "password": "password123",
   *   "password_confirmation": "password123",
   *   "phone": "1234567890",
   *   "specialization": "Cardiology",
   *   "license_number": "LIC-12345"
   * }
   *
   * Example Response (201 Created):
   * {
   *   "message": "Doctor registered successfully",
   *   "doctor": {
   *     "id": 1,
   *     "name": "Dr. John Smith",
   *     "email": "john@clinic.com",
   *     "specialization": "Cardiology",
   *     "api_token": "xc4d9e0f1g2h3i4j5k6l7m8n9o0p1q2r3s4t5u6v7w8x9y0z1a2b3c4d5e6f7g8h9"
   *   },
   *   "token": "xc4d9e0f1g2h3i4j5k6l7m8n9o0p1q2r3s4t5u6v7w8x9y0z1a2b3c4d5e6f7g8h9"
   * }
   */
  public function register(RegisterDoctorRequest $request): JsonResponse
  {
    // Create the doctor with validated data
    $doctor = Doctor::create([
      'name' => $request->name,
      'email' => $request->email,
      'password' => Hash::make($request->password),
      'phone' => $request->phone,
      'specialization' => $request->specialization,
      'license_number' => $request->license_number,
      'api_token' => Str::random(80),
    ]);

    return response()->json([
      'message' => 'Doctor registered successfully',
      'doctor' => [
        'id' => $doctor->id,
        'name' => $doctor->name,
        'email' => $doctor->email,
        'specialization' => $doctor->specialization,
        'api_token' => $doctor->api_token,
      ],
      'token' => $doctor->api_token,
    ], 201);
  }

  /**
   * Login a doctor
   *
   * @param LoginDoctorRequest $request
   * @return JsonResponse
   *
   * Example Request:
   * {
   *   "email": "john@clinic.com",
   *   "password": "password123"
   * }
   *
   * Example Response (200 OK):
   * {
   *   "message": "Login successful",
   *   "doctor": {
   *     "id": 1,
   *     "name": "Dr. John Smith",
   *     "email": "john@clinic.com",
   *     "specialization": "Cardiology"
   *   },
   *   "token": "xc4d9e0f1g2h3i4j5k6l7m8n9o0p1q2r3s4t5u6v7w8x9y0z1a2b3c4d5e6f7g8h9"
   * }
   */
  public function login(LoginDoctorRequest $request): JsonResponse
  {
    // Find doctor by email
    $doctor = Doctor::where('email', $request->email)->first();

    // Check if doctor exists and password is correct
    if (!$doctor || !Hash::check($request->password, $doctor->password)) {
      return response()->json([
        'message' => 'Invalid email or password',
      ], 401);
    }

    // Regenerate API token on each login
    $doctor->api_token = Str::random(80);
    $doctor->save();

    return response()->json([
      'message' => 'Login successful',
      'doctor' => [
        'id' => $doctor->id,
        'name' => $doctor->name,
        'email' => $doctor->email,
        'specialization' => $doctor->specialization,
      ],
      'token' => $doctor->api_token,
    ], 200);
  }

  /**
   * Logout a doctor (invalidate token)
   *
   * @return JsonResponse
   *
   * Example Response (200 OK):
   * {
   *   "message": "Logged out successfully"
   * }
   *
   * Note: Requires 'auth:doctor_api' middleware
   */
  public function logout(): JsonResponse
  {
    // Get authenticated doctor from token
    $doctor = auth('doctor_api')->user();

    if ($doctor) {
      // Clear the API token
      $doctor->api_token = null;
      $doctor->save();
    }

    return response()->json([
      'message' => 'Logged out successfully',
    ], 200);
  }

  /**
   * Get authenticated doctor profile
   *
   * @return JsonResponse
   *
   * Example Response (200 OK):
   * {
   *   "id": 1,
   *   "name": "Dr. John Smith",
   *   "email": "john@clinic.com",
   *   "phone": "1234567890",
   *   "specialization": "Cardiology",
   *   "license_number": "LIC-12345",
   *   "bio": "Experienced cardiologist with 10 years of practice",
   *   "created_at": "2025-11-21T10:30:00.000000Z"
   * }
   *
   * Note: Requires 'auth:doctor_api' middleware
   */
  public function profile(): JsonResponse
  {
    // Get authenticated doctor from token
    $doctor = auth('doctor_api')->user();

    if (!$doctor) {
      return response()->json([
        'message' => 'Unauthenticated',
      ], 401);
    }

    return response()->json($doctor, 200);
  }
}
