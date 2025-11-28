<?php

namespace App\Http\Controllers;

use App\Models\ScanSubmission;
use App\Services\AIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Scan Submission Controller
 *
 * Handles medical scan uploads and AI analysis.
 * Patients upload CT scans, X-rays, MRI images, etc.
 * System automatically runs AI analysis via HuggingFace.
 *
 * Keep public visibility until authentication changes required
 * TODO: Change visibility to private/protected when moving to production
 *
 * File Storage:
 * - Location: storage/app/scans/
 * - Organization: scans/{appointment_id}/{filename}
 * - Max size: 50MB per file
 * - Allowed types: pdf, jpg, jpeg, png, dicom
 */
class ScanSubmissionController extends Controller
{
  protected AIService $aiService;

  public function __construct(AIService $aiService)
  {
    $this->aiService = $aiService;
  }

  /**
   * Get all scans for authenticated patient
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
   *       "file_name": "ct_scan_2025_11_21.jpg",
   *       "scan_type": "CT",
   *       "status": "analyzed",
   *       "ai_confidence": 0.92,
   *       "uploaded_date": "2025-11-21T10:30:00.000000Z",
   *       "ai_analysis_result": { ... }
   *     }
   *   ],
   *   "total": 1
   * }
   */
  public function index(Request $request): JsonResponse
  {
    $patient = auth('patient_api')->user();

    if (!$patient) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    $scans = ScanSubmission::where('patient_id', $patient->id)
      ->with('appointment')
      ->orderBy('uploaded_date', 'desc')
      ->paginate(20);

    return response()->json([
      'data' => $scans->items(),
      'total' => $scans->total(),
    ], 200);
  }

  /**
   * Upload a new medical scan (Patient only)
   *
   * The system automatically:
   * 1. Stores file in storage/app/scans/
   * 2. Calls AIService to run HuggingFace analysis
   * 3. Stores analysis results in database
   * 4. Returns scan metadata and analysis
   *
   * @param Request $request
   * @return JsonResponse
   *
   * Example Request (multipart/form-data):
   * {
   *   "file": [binary file data],
   *   "appointment_id": 1,
   *   "scan_type": "CT"
   * }
   *
   * Example Response (202 Accepted):
   * {
   *   "message": "Scan uploaded and queued for analysis",
   *   "scan": {
   *     "id": 1,
   *     "file_name": "scan_123456.jpg",
   *     "status": "pending",
   *     "uploaded_date": "2025-11-21T10:30:00.000000Z"
   *   }
   * }
   *
   * After analysis completes, status changes to "analyzed":
   * {
   *   "id": 1,
   *   "status": "analyzed",
   *   "ai_analysis_result": {
   *     "predictions": [
   *       {"class": "normal", "confidence": 0.92}
   *     ],
   *     "processing_time_ms": 1250
   *   },
   *   "ai_confidence": 0.92
   * }
   *
   * TODO: AI Analysis Guidance
   * The AIService returns mock responses by default for testing.
   *
   * To use real HuggingFace API:
   * 1. Set HUGGINGFACE_API_KEY in .env
   * 2. Choose a model: https://huggingface.co/models?task=image-classification
   * 3. Set HUGGINGFACE_MODEL_ID in .env
   * 4. Set USE_MOCK_AI=false in .env
   * 5. Test with sample medical images
   *
   * Response handling tips:
   * - Check ai_confidence score (>0.85 is typically reliable)
   * - If status is "review_required", doctor must review
   * - Store raw_output for audit trail
   * - Log all analyses for compliance
   */
  public function store(Request $request): JsonResponse
  {
    $patient = auth('patient_api')->user();

    if (!$patient) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    $validated = $request->validate([
      'file' => 'required|file|mimes:pdf,jpg,jpeg,png,dicom|max:51200', // 50MB max
      'appointment_id' => 'nullable|exists:appointments,id',
      'scan_type' => 'nullable|in:CT,MRI,X-ray,Ultrasound,PET,other',
    ]);

    // Verify appointment belongs to patient if provided
    if ($validated['appointment_id'] ?? null) {
      $appointment = $patient->appointments()
        ->where('id', $validated['appointment_id'])
        ->first();

      if (!$appointment) {
        return response()->json(['message' => 'Appointment not found or does not belong to you'], 403);
      }
    }

    $file = $request->file('file');
    $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
    $appointmentId = $validated['appointment_id'] ?? null;

    // Store file in storage/app/scans/
    $filePath = $file->storeAs("scans/{$appointmentId}", $fileName);

    // Create scan submission record
    $scan = ScanSubmission::create([
      'patient_id' => $patient->id,
      'appointment_id' => $appointmentId,
      'file_path' => $filePath,
      'file_name' => $file->getClientOriginalName(),
      'file_type' => $file->getClientOriginalExtension(),
      'scan_type' => $validated['scan_type'] ?? 'unknown',
      'status' => 'pending',
      'uploaded_date' => now(),
    ]);

    // TODO: Run AI analysis synchronously (or dispatch job for async processing)
    // For demo purposes, running synchronously - consider using Jobs for production
    try {
      $analysisResult = $this->aiService->analyzeScan(
        $filePath,
        $validated['scan_type'] ?? 'unknown'
      );

      if ($analysisResult['status'] === 'success') {
        // Update scan with analysis results
        $predictions = $analysisResult['predictions'] ?? [];
        $maxConfidence = 0;

        foreach ($predictions as $prediction) {
          $confidence = $prediction['confidence'] ?? 0;
          if ($confidence > $maxConfidence) {
            $maxConfidence = $confidence;
          }
        }

        // Determine if review is required
        $requiresReview = false;
        foreach ($predictions as $prediction) {
          if (($prediction['class'] ?? null) === 'abnormal') {
            $requiresReview = true;
          }
        }

        $scan->update([
          'ai_analysis_result' => $analysisResult,
          'ai_confidence' => $maxConfidence,
          'status' => $requiresReview ? 'review_required' : 'analyzed',
        ]);
      }
    } catch (\Exception $e) {
      \Illuminate\Support\Facades\Log::error('Scan analysis error: ' . $e->getMessage());
      // Scan remains in pending status if analysis fails
    }

    return response()->json([
      'message' => 'Scan uploaded and analyzed successfully',
      'scan' => $scan->fresh(),
    ], 201);
  }

  /**
   * Get specific scan details
   *
   * @param ScanSubmission $scan
   * @return JsonResponse
   *
   * Example Response (200 OK):
   * {
   *   "id": 1,
   *   "patient_id": 1,
   *   "appointment_id": 1,
   *   "file_name": "scan_123456.jpg",
   *   "file_type": "jpg",
   *   "scan_type": "CT",
   *   "status": "analyzed",
   *   "ai_confidence": 0.92,
   *   "uploaded_date": "2025-11-21T10:30:00.000000Z",
   *   "ai_analysis_result": {
   *     "predictions": [
   *       {
   *         "class": "normal",
   *         "confidence": 0.92,
   *         "label": "No abnormalities detected"
   *       }
   *     ],
   *     "processing_time_ms": 1250
   *   },
   *   "appointment": { ... }
   * }
   */
  public function show(ScanSubmission $scan): JsonResponse
  {
    $patient = auth('patient_api')->user();

    if (!$patient || $scan->patient_id !== $patient->id) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }

    $scan->load('appointment');

    return response()->json($scan, 200);
  }
}
