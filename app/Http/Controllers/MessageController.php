<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Message Controller
 *
 * Handles 1-to-1 messaging between doctors and patients within appointments.
 * Uses polymorphic relationships to support both Doctor and Patient senders.
 *
 * Keep public visibility until authentication changes required
 * TODO: Change visibility to private/protected when moving to production
 *
 * Messaging Flow:
 * 1. Doctor/Patient sends message in appointment context
 * 2. System stores message with sender type and ID
 * 3. Receiver can query messages for appointment
 * 4. Messages can be marked as read
 * 5. Full conversation history available sorted by date
 */
class MessageController extends Controller
{
  /**
   * Get all messages for an appointment
   *
   * Returns all messages (both directions) for a conversation,
   * sorted by creation date (oldest first).
   *
   * @param Appointment $appointment
   * @param Request $request
   * @return JsonResponse
   *
   * Example Response (200 OK):
   * {
   *   "appointment_id": 1,
   *   "doctor": {
   *     "id": 1,
   *     "name": "Dr. John Smith"
   *   },
   *   "patient": {
   *     "id": 1,
   *     "name": "John Doe"
   *   },
   *   "messages": [
   *     {
   *       "id": 1,
   *       "sender_type": "doctor",
   *       "sender_id": 1,
   *       "sender": {
   *         "id": 1,
   *         "name": "Dr. John Smith",
   *         "type": "doctor"
   *       },
   *       "message": "Hello John, how are you feeling today?",
   *       "is_read": true,
   *       "read_at": "2025-11-21T11:00:00.000000Z",
   *       "created_at": "2025-11-21T10:30:00.000000Z"
   *     },
   *     {
   *       "id": 2,
   *       "sender_type": "patient",
   *       "sender_id": 1,
   *       "sender": {
   *         "id": 1,
   *         "name": "John Doe",
   *         "type": "patient"
   *       },
   *       "message": "Good, the medication is helping!",
   *       "is_read": true,
   *       "read_at": "2025-11-21T10:45:00.000000Z",
   *       "created_at": "2025-11-21T10:35:00.000000Z"
   *     }
   *   ],
   *   "unread_count": 0,
   *   "total": 2
   * }
   */
  public function index(Appointment $appointment, Request $request): JsonResponse
  {
    $user = auth('doctor_api')->user() ?? auth('patient_api')->user();

    if (!$user) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    // Verify user is part of this appointment
    $isDoctor = auth('doctor_api')->check() && $appointment->doctor_id === $user->id;
    $isPatient = auth('patient_api')->check() && $appointment->patient_id === $user->id;

    if (!$isDoctor && !$isPatient) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }

    // Get all messages for appointment
    $messages = Message::forAppointment($appointment->id)
      ->with('sender')
      ->get();

    // Mark unread messages as read for current user
    $currentUserType = auth('doctor_api')->check() ? 'doctor' : 'patient';
    Message::where('appointment_id', $appointment->id)
      ->whereNot('sender_type', $currentUserType)
      ->where('is_read', false)
      ->update(['is_read' => true, 'read_at' => now()]);

    // Build response with formatted message data
    $formattedMessages = $messages->map(function ($message) {
      return [
        'id' => $message->id,
        'sender_type' => $message->sender_type,
        'sender_id' => $message->sender_id,
        'sender' => [
          'id' => $message->sender->id,
          'name' => $message->sender->name,
          'type' => $message->sender_type,
        ],
        'message' => $message->message,
        'is_read' => $message->is_read,
        'read_at' => $message->read_at,
        'created_at' => $message->created_at,
      ];
    });

    return response()->json([
      'appointment_id' => $appointment->id,
      'doctor' => [
        'id' => $appointment->doctor->id,
        'name' => $appointment->doctor->name,
      ],
      'patient' => [
        'id' => $appointment->patient->id,
        'name' => $appointment->patient->name,
      ],
      'messages' => $formattedMessages,
      'unread_count' => $messages->where('is_read', false)->count(),
      'total' => $messages->count(),
    ], 200);
  }

  /**
   * Send a message in an appointment conversation
   *
   * Doctor or patient sends a message to the other party within appointment context.
   * Message is automatically associated with correct sender (polymorphic).
   *
   * @param Request $request
   * @return JsonResponse
   *
   * Example Request:
   * {
   *   "appointment_id": 1,
   *   "message": "I've reviewed your latest scan results. Everything looks normal!"
   * }
   *
   * Example Response (201 Created):
   * {
   *   "message": "Message sent successfully",
   *   "data": {
   *     "id": 3,
   *     "appointment_id": 1,
   *     "sender_type": "doctor",
   *     "sender_id": 1,
   *     "message": "I've reviewed your latest scan results. Everything looks normal!",
   *     "is_read": false,
   *     "created_at": "2025-11-21T10:30:00.000000Z"
   *   }
   * }
   *
   * TODO: Real-time updates
   * When implementing real-time features:
   * 1. Add WebSocket support (Laravel Echo + Pusher/Redis)
   * 2. Broadcast message to appointment participants
   * 3. Update unread count in real-time
   * 4. Add typing indicators
   * 5. Add read receipts (already available via is_read/read_at)
   */
  public function send(Request $request): JsonResponse
  {
    $doctor = auth('doctor_api')->user();
    $patient = auth('patient_api')->user();
    $user = $doctor ?? $patient;

    if (!$user) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    $validated = $request->validate([
      'appointment_id' => 'required|exists:appointments,id',
      'message' => 'required|string|max:5000',
    ]);

    $appointment = Appointment::findOrFail($validated['appointment_id']);

    // Verify user is part of appointment
    if ($doctor && $appointment->doctor_id !== $doctor->id) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }

    if ($patient && $appointment->patient_id !== $patient->id) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }

    // Determine sender type
    $senderType = $doctor ? 'doctor' : 'patient';

    // Create message with polymorphic relationship
    $message = Message::create([
      'appointment_id' => $validated['appointment_id'],
      'sender_id' => $user->id,
      'sender_type' => $senderType,
      'message' => $validated['message'],
    ]);

    return response()->json([
      'message' => 'Message sent successfully',
      'data' => [
        'id' => $message->id,
        'appointment_id' => $message->appointment_id,
        'sender_type' => $message->sender_type,
        'sender_id' => $message->sender_id,
        'message' => $message->message,
        'is_read' => $message->is_read,
        'created_at' => $message->created_at,
      ],
    ], 201);
  }
}
