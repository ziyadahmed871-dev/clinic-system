<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\ScanSubmission;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
  /**
   * Doctor Dashboard
   */
  public function doctorDashboard(Request $request)
  {
    $doctor = Auth::user();
    $today = now()->toDateString();

    // Get today's appointments count
    $todayCount = Appointment::where('doctor_id', $doctor->id)
      ->whereDate('appointment_date', $today)
      ->count();

    // Get pending scans count (scans awaiting doctor review)
    $pendingScansCount = ScanSubmission::where('status', 'pending')
      ->count();

    // Get unread messages count
    $unreadCount = Message::unread()->count();

    // Get active prescriptions count
    $activePrescriptionsCount = Prescription::where('doctor_id', $doctor->id)
      ->where('status', 'active')
      ->count();

    // Get recent appointments (next 5)
    $recentAppointments = Appointment::where('doctor_id', $doctor->id)
      ->where('appointment_date', '>=', $today)
      ->orderBy('appointment_date')
      ->take(5)
      ->get();

    // Get recent prescriptions
    $recentPrescriptions = Prescription::where('doctor_id', $doctor->id)
      ->orderByDesc('created_at')
      ->take(5)
      ->get();

    return Inertia::render('doctor/Dashboard', [
      'statistics' => [
        'todayCount' => $todayCount,
        'pendingScansCount' => $pendingScansCount,
        'unreadCount' => $unreadCount,
        'activePrescriptionsCount' => $activePrescriptionsCount,
      ],
      'recentAppointments' => $recentAppointments,
      'recentPrescriptions' => $recentPrescriptions,
    ]);
  }

  /**
   * Patient Dashboard
   */
  public function patientDashboard(Request $request)
  {
    $patient = Auth::user();
    $today = now()->toDateString();

    // Get upcoming appointments count
    $upcomingCount = Appointment::where('patient_id', $patient->id)
      ->where('appointment_date', '>=', $today)
      ->count();

    // Get pending scans count (scans without analysis)
    $pendingScansCount = ScanSubmission::where('patient_id', $patient->id)
      ->where('status', 'pending')
      ->count();

    // Get active prescriptions count
    $activePrescriptionsCount = Prescription::whereHas('patient', function ($query) use ($patient) {
      $query->where('id', $patient->id);
    })->where('status', 'active')->count();

    // Get unread messages count
    $unreadCount = Message::unread()->count();

    // Get recent appointments
    $recentAppointments = Appointment::where('patient_id', $patient->id)
      ->where('appointment_date', '>=', $today)
      ->orderBy('appointment_date')
      ->take(5)
      ->get();

    // Get recent scans
    $recentScans = ScanSubmission::where('patient_id', $patient->id)
      ->orderByDesc('created_at')
      ->take(5)
      ->get();

    return Inertia::render('patient/Dashboard', [
      'statistics' => [
        'upcomingCount' => $upcomingCount,
        'pendingScansCount' => $pendingScansCount,
        'activePrescriptionsCount' => $activePrescriptionsCount,
        'unreadCount' => $unreadCount,
      ],
      'recentAppointments' => $recentAppointments,
      'recentScans' => $recentScans,
    ]);
  }
}
