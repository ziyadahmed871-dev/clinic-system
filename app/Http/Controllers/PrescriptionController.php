<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Prescription Controller
 *
 * Handles prescription creation, updates, and retrieval.
 * Doctors can create prescriptions for appointments.
 * Patients can view prescriptions issued to them.
 *
 * Keep public visibility until authentication changes required
 * TODO: Change visibility to private/protected when moving to production
 */
class PrescriptionController extends Controller
{
  /**
   * Get all prescriptions for a doctor
   *
   * @param Request $request
   * @return JsonResponse
   *
   * Example Response (200 OK):
   * {
   *   "data": [
   *     {
   *       "id": 1,
   *       "appointment_id": 1,
   *       "patient_id": 1,
   *       "medications": [
   *         {"name": "Aspirin", "strength": "500mg"}
   *       ],
   *       "dosage": "1 tablet",
   *       "frequency": "Twice daily",
   *       "duration": "10 days",
   *       "status": "active",
   *       "prescribed_date": "2025-11-21T10:30:00.000000Z"
   *     }
   *   ],
   *   "total": 1
   * }
   */
  public function doctorIndex(Request $request): JsonResponse
  {
    $doctor = auth('doctor_api')->user();

    if (!$doctor) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    $prescriptions = Prescription::where('doctor_id', $doctor->id)
      ->with('patient', 'appointment')
      ->paginate(20);

    return response()->json([
      'data' => $prescriptions->items(),
      'total' => $prescriptions->total(),
      'per_page' => $prescriptions->perPage(),
      'current_page' => $prescriptions->currentPage(),
    ], 200);
  }

  /**
   * Get all prescriptions for a patient
   *
   * @param Request $request
   * @return JsonResponse
   *
   * Example Response (200 OK):
   * {
   *   "data": [
   *     {
   *       "id": 1,
   *       "doctor_id": 1,
   *       "appointment_id": 1,
   *       "medications": [ ... ],
   *       "dosage": "1 tablet",
   *       "frequency": "Twice daily",
   *       "status": "active"
   *     }
   *   ]
   * }
   */
  public function patientIndex(Request $request): JsonResponse
  {
    $patient = auth('patient_api')->user();

    if (!$patient) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    $prescriptions = Prescription::where('patient_id', $patient->id)
      ->with('doctor', 'appointment')
      ->paginate(20);

    return response()->json([
      'data' => $prescriptions->items(),
      'total' => $prescriptions->total(),
    ], 200);
  }

  /**
   * Create a new prescription (Doctor only)
   *
   * @param Request $request
   * @return JsonResponse
   *
   * Example Request:
   * {
   *   "appointment_id": 1,
   *   "medications": [
   *     {"name": "Aspirin", "strength": "500mg"},
   *     {"name": "Ibuprofen", "strength": "400mg"}
   *   ],
   *   "dosage": "1 tablet",
   *   "frequency": "Twice daily",
   *   "duration": "10 days",
   *   "instructions": "Take with food, avoid alcohol"
   * }
   *
   * Example Response (201 Created):
   * {
   *   "message": "Prescription created successfully",
   *   "prescription": {
   *     "id": 1,
   *     "appointment_id": 1,
   *     "status": "active"
   *   }
   * }
   */
  public function store(Request $request): JsonResponse
  {
    $doctor = auth('doctor_api')->user();

    if (!$doctor) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    $validated = $request->validate([
      'appointment_id' => 'required|exists:appointments,id',
      'medications' => 'required|array|min:1',
      'dosage' => 'required|string|max:100',
      'frequency' => 'required|string|max:100',
      'duration' => 'required|string|max:100',
      'instructions' => 'nullable|string|max:1000',
    ]);

    // Get appointment to verify doctor and patient
    $appointment = Appointment::findOrFail($validated['appointment_id']);

    if ($appointment->doctor_id !== $doctor->id) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }

    $prescription = Prescription::create([
      'doctor_id' => $doctor->id,
      'patient_id' => $appointment->patient_id,
      'appointment_id' => $validated['appointment_id'],
      'medications' => $validated['medications'],
      'dosage' => $validated['dosage'],
      'frequency' => $validated['frequency'],
      'duration' => $validated['duration'],
      'instructions' => $validated['instructions'] ?? null,
      'prescribed_date' => now(),
    ]);

    return response()->json([
      'message' => 'Prescription created successfully',
      'prescription' => $prescription,
    ], 201);
  }

  /**
   * Get specific prescription details
   *
   * @param Prescription $prescription
   * @return JsonResponse
   *
   * Example Response (200 OK):
   * {
   *   "id": 1,
   *   "doctor_id": 1,
   *   "patient_id": 1,
   *   "appointment_id": 1,
   *   "medications": [ ... ],
   *   "dosage": "1 tablet",
   *   "frequency": "Twice daily",
   *   "duration": "10 days",
   *   "status": "active",
   *   "doctor": { ... },
   *   "patient": { ... }
   * }
   */
  public function show(Prescription $prescription): JsonResponse
  {
    // Check authorization
    $user = auth('doctor_api')->user() ?? auth('patient_api')->user();

    if (!$user) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    if (auth('doctor_api')->check() && $prescription->doctor_id !== $user->id) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }

    if (auth('patient_api')->check() && $prescription->patient_id !== $user->id) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }

    $prescription->load(['doctor', 'patient', 'appointment']);

    return response()->json($prescription, 200);
  }

  /**
   * Update prescription (Doctor only)
   *
   * @param Request $request
   * @param Prescription $prescription
   * @return JsonResponse
   *
   * Example Request:
   * {
   *   "status": "completed",
   *   "instructions": "Take with food, updated instructions"
   * }
   *
   * Example Response (200 OK):
   * {
   *   "message": "Prescription updated successfully",
   *   "prescription": { ... }
   * }
   */
  public function update(Request $request, Prescription $prescription): JsonResponse
  {
    $doctor = auth('doctor_api')->user();

    if (!$doctor || $prescription->doctor_id !== $doctor->id) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }

    $validated = $request->validate([
      'medications' => 'nullable|array|min:1',
      'dosage' => 'nullable|string|max:100',
      'frequency' => 'nullable|string|max:100',
      'duration' => 'nullable|string|max:100',
      'instructions' => 'nullable|string|max:1000',
      'status' => 'nullable|in:active,completed,cancelled',
    ]);

    $prescription->update(array_filter($validated));

    return response()->json([
      'message' => 'Prescription updated successfully',
      'prescription' => $prescription,
    ], 200);
  }

  /**
   * Delete prescription (Doctor only)
   *
   * @param Prescription $prescription
   * @return JsonResponse
   *
   * Example Response (200 OK):
   * {
   *   "message": "Prescription deleted successfully"
   * }
   */
  public function destroy(Prescription $prescription): JsonResponse
  {
    $doctor = auth('doctor_api')->user();

    if (!$doctor || $prescription->doctor_id !== $doctor->id) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }

    $prescription->delete();

    return response()->json([
      'message' => 'Prescription deleted successfully',
    ], 200);
  }
}
