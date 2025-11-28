<?php

namespace App\Http\Controllers\Auth;

use App\Models\Patient;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterPatientRequest;
use App\Http\Requests\Auth\LoginPatientRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;

/**
 * Patient Authentication Controller
 *
 * Handles patient registration, login, logout, and profile retrieval.
 * All methods return JSON responses for API consumption.
 *
 * Keep public visibility until authentication changes required
 * TODO: Change visibility to private/protected when moving to production
 *
 * Note: This controller uses API tokens for authentication.
 * When Laravel Sanctum is installed, update to use Sanctum tokens.
 */
class PatientAuthController extends Controller
{
  /**
   * Register a new patient
   *
   * @param RegisterPatientRequest $request
   * @return JsonResponse
   *
   * Example Request:
   * {
   *   "name": "John Doe",
   *   "email": "john@example.com",
   *   "password": "password123",
   *   "password_confirmation": "password123",
   *   "phone": "1234567890",
   *   "date_of_birth": "1990-01-15",
   *   "gender": "male"
   * }
   *
   * Example Response (201 Created):
   * {
   *   "message": "Patient registered successfully",
   *   "patient": {
   *     "id": 1,
   *     "name": "John Doe",
   *     "email": "john@example.com",
   *     "phone": "1234567890",
   *     "gender": "male"
   *   },
   *   "token": "xc4d9e0f1g2h3i4j5k6l7m8n9o0p1q2r3s4t5u6v7w8x9y0z1a2b3c4d5e6f7g8h9"
   * }
   */
  public function register(RegisterPatientRequest $request): JsonResponse
  {
    // Create the patient with validated data
    $patient = Patient::create([
      'name' => $request->name,
      'email' => $request->email,
      'password' => Hash::make($request->password),
      'phone' => $request->phone,
      'date_of_birth' => $request->date_of_birth,
      'gender' => $request->gender,
      'api_token' => Str::random(80),
    ]);

    return response()->json([
      'message' => 'Patient registered successfully',
      'patient' => [
        'id' => $patient->id,
        'name' => $patient->name,
        'email' => $patient->email,
        'phone' => $patient->phone,
        'gender' => $patient->gender,
      ],
      'token' => $patient->api_token,
    ], 201);
  }

  /**
   * Login a patient
   *
   * @param LoginPatientRequest $request
   * @return JsonResponse
   *
   * Example Request:
   * {
   *   "email": "john@example.com",
   *   "password": "password123"
   * }
   *
   * Example Response (200 OK):
   * {
   *   "message": "Login successful",
   *   "patient": {
   *     "id": 1,
   *     "name": "John Doe",
   *     "email": "john@example.com",
   *     "phone": "1234567890"
   *   },
   *   "token": "xc4d9e0f1g2h3i4j5k6l7m8n9o0p1q2r3s4t5u6v7w8x9y0z1a2b3c4d5e6f7g8h9"
   * }
   */
  public function login(LoginPatientRequest $request): JsonResponse
  {
    // Find patient by email
    $patient = Patient::where('email', $request->email)->first();

    // Check if patient exists and password is correct
    if (!$patient || !Hash::check($request->password, $patient->password)) {
      return response()->json([
        'message' => 'Invalid email or password',
      ], 401);
    }

    // Regenerate API token on each login
    $patient->api_token = Str::random(80);
    $patient->save();

    return response()->json([
      'message' => 'Login successful',
      'patient' => [
        'id' => $patient->id,
        'name' => $patient->name,
        'email' => $patient->email,
        'phone' => $patient->phone,
      ],
      'token' => $patient->api_token,
    ], 200);
  }

  /**
   * Logout a patient (invalidate token)
   *
   * @return JsonResponse
   *
   * Example Response (200 OK):
   * {
   *   "message": "Logged out successfully"
   * }
   *
   * Note: Requires 'auth:patient_api' middleware
   */
  public function logout(): JsonResponse
  {
    // Get authenticated patient from token
    $patient = auth('patient_api')->user();

    if ($patient) {
      // Clear the API token
      $patient->api_token = null;
      $patient->save();
    }

    return response()->json([
      'message' => 'Logged out successfully',
    ], 200);
  }

  /**
   * Get authenticated patient profile
   *
   * @return JsonResponse
   *
   * Example Response (200 OK):
   * {
   *   "id": 1,
   *   "name": "John Doe",
   *   "email": "john@example.com",
   *   "phone": "1234567890",
   *   "date_of_birth": "1990-01-15",
   *   "gender": "male",
   *   "address": "123 Main St",
   *   "medical_history": "No known allergies",
   *   "created_at": "2025-11-21T10:30:00.000000Z"
   * }
   *
   * Note: Requires 'auth:patient_api' middleware
   */
  public function profile(): JsonResponse
  {
    // Get authenticated patient from token
    $patient = auth('patient_api')->user();

    if (!$patient) {
      return response()->json([
        'message' => 'Unauthenticated',
      ], 401);
    }

    return response()->json($patient, 200);
  }
}
