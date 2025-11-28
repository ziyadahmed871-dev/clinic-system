<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Appointment Controller
 *
 * Handles all appointment-related operations for both doctors and patients.
 * Doctors can create appointments and view/update appointment status.
 * Patients can view their appointments.
 *
 * Keep public visibility until authentication changes required
 * TODO: Change visibility to private/protected when moving to production
 */
class AppointmentController extends Controller
{
    /**
     * Get all appointments for a specific doctor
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
     *       "patient_id": 1,
     *       "appointment_date": "2025-12-01T14:30:00.000000Z",
     *       "appointment_time": "14:30",
     *       "reason": "Regular Checkup",
     *       "status": "pending",
     *       "notes": "Initial consultation",
     *       "patient": {
     *         "id": 1,
     *         "name": "John Doe",
     *         "email": "john@example.com"
     *       }
     *     }
     *   ],
     *   "total": 1
     * }
     *
     * Note: Requires 'auth:doctor_api' middleware
     */
    public function doctorIndex(Request $request): JsonResponse
    {
        $doctor = auth('doctor_api')->user();

        if (!$doctor) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->with('patient')
            ->paginate(20);

        return response()->json([
            'data' => $appointments->items(),
            'total' => $appointments->total(),
            'per_page' => $appointments->perPage(),
            'current_page' => $appointments->currentPage(),
        ], 200);
    }

    /**
     * Get all appointments for a specific patient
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
     *       "patient_id": 1,
     *       "appointment_date": "2025-12-01T14:30:00.000000Z",
     *       "appointment_time": "14:30",
     *       "reason": "Regular Checkup",
     *       "status": "pending",
     *       "doctor": {
     *         "id": 1,
     *         "name": "Dr. John Smith",
     *         "specialization": "Cardiology"
     *       }
     *     }
     *   ],
     *   "total": 1
     * }
     *
     * Note: Requires 'auth:patient_api' middleware
     */
    public function patientIndex(Request $request): JsonResponse
    {
        $patient = auth('patient_api')->user();

        if (!$patient) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $appointments = Appointment::where('patient_id', $patient->id)
            ->with('doctor')
            ->paginate(20);

        return response()->json([
            'data' => $appointments->items(),
            'total' => $appointments->total(),
            'per_page' => $appointments->perPage(),
            'current_page' => $appointments->currentPage(),
        ], 200);
    }

    /**
     * Create a new appointment (Doctor only)
     *
     * @param Request $request
     * @return JsonResponse
     *
     * Example Request:
     * {
     *   "patient_id": 1,
     *   "appointment_date": "2025-12-01T14:30:00",
     *   "appointment_time": "14:30",
     *   "reason": "Regular Checkup",
     *   "notes": "Patient reported chest pain"
     * }
     *
     * Example Response (201 Created):
     * {
     *   "message": "Appointment created successfully",
     *   "appointment": {
     *     "id": 1,
     *     "doctor_id": 1,
     *     "patient_id": 1,
     *     "appointment_date": "2025-12-01T14:30:00.000000Z",
     *     "appointment_time": "14:30",
     *     "reason": "Regular Checkup",
     *     "status": "pending"
     *   }
     * }
     *
     * Note: Requires 'auth:doctor_api' middleware
     */
    public function store(Request $request): JsonResponse
    {
        $doctor = auth('doctor_api')->user();

        if (!$doctor) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_date' => 'required|date|after:now',
            'appointment_time' => 'required|date_format:H:i',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $appointment = Appointment::create([
            'doctor_id' => $doctor->id,
            'patient_id' => $validated['patient_id'],
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'reason' => $validated['reason'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'message' => 'Appointment created successfully',
            'appointment' => $appointment,
        ], 201);
    }

    /**
     * Get a specific appointment details
     *
     * @param Appointment $appointment
     * @return JsonResponse
     *
     * Example Response (200 OK):
     * {
     *   "id": 1,
     *   "doctor_id": 1,
     *   "patient_id": 1,
     *   "appointment_date": "2025-12-01T14:30:00.000000Z",
     *   "appointment_time": "14:30",
     *   "reason": "Regular Checkup",
     *   "status": "pending",
     *   "notes": "Initial consultation",
     *   "doctor": { ... },
     *   "patient": { ... },
     *   "prescriptions": [ ... ],
     *   "messages": [ ... ]
     * }
     */
    public function show(Appointment $appointment): JsonResponse
    {
        // Check authorization: doctor/patient can only view their own appointments
        $user = auth('doctor_api')->user() ?? auth('patient_api')->user();

        if (
            !$user || (!auth('doctor_api')->check() && $appointment->patient_id !== $user->id) ||
            (!auth('patient_api')->check() && $appointment->doctor_id !== $user->id)
        ) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $appointment->load(['doctor', 'patient', 'prescriptions', 'messages']);

        return response()->json($appointment, 200);
    }

    /**
     * Update appointment status (Doctor only)
     *
     * @param Request $request
     * @param Appointment $appointment
     * @return JsonResponse
     *
     * Example Request:
     * {
     *   "status": "completed"
     * }
     *
     * Example Response (200 OK):
     * {
     *   "message": "Appointment status updated",
     *   "appointment": {
     *     "id": 1,
     *     "status": "completed"
     *   }
     * }
     *
     * Note: Requires 'auth:doctor_api' middleware
     */
    public function updateStatus(Request $request, Appointment $appointment): JsonResponse
    {
        $doctor = auth('doctor_api')->user();

        if (!$doctor || $appointment->doctor_id !== $doctor->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,completed,cancelled',
        ]);

        $appointment->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Appointment status updated',
            'appointment' => $appointment,
        ], 200);
    }

    /**
     * Delete an appointment (Doctor only)
     *
     * @param Appointment $appointment
     * @return JsonResponse
     *
     * Example Response (200 OK):
     * {
     *   "message": "Appointment deleted successfully"
     * }
     *
     * Note: Requires 'auth:doctor_api' middleware
     */
    public function destroy(Appointment $appointment): JsonResponse
    {
        $doctor = auth('doctor_api')->user();

        if (!$doctor || $appointment->doctor_id !== $doctor->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $appointment->delete();

        return response()->json([
            'message' => 'Appointment deleted successfully',
        ], 200);
    }
}
