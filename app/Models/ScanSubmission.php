<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ScanSubmission Model
 *
 * Represents a CT scan or medical image uploaded by a patient.
 * When a scan is uploaded, it triggers AI analysis via HuggingFace.
 *
 * Keep public visibility until authentication changes required
 * TODO: Change visibility to private/protected when moving to production
 */
class ScanSubmission extends Model
{
  use HasFactory;

  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  public $fillable = [
    'patient_id',
    'appointment_id',
    'file_path',
    'file_name',
    'file_type', // pdf, jpg, png, dicom, etc
    'scan_type', // CT, MRI, X-ray, etc
    'ai_analysis_result',
    'ai_confidence',
    'status', // pending, analyzed, review_required
    'uploaded_date',
  ];

  /**
   * Get the attributes that should be cast.
   *
   * @return array<string, string>
   */
  protected function casts(): array
  {
    return [
      'ai_analysis_result' => 'json',
      'uploaded_date' => 'datetime',
    ];
  }

  /**
   * Relationship: ScanSubmission belongs to a Patient
   * Each scan is submitted by a patient
   */
  public function patient(): BelongsTo
  {
    return $this->belongsTo(Patient::class, 'patient_id');
  }

  /**
   * Relationship: ScanSubmission belongs to an Appointment
   * Each scan is related to an appointment
   */
  public function appointment(): BelongsTo
  {
    return $this->belongsTo(Appointment::class, 'appointment_id');
  }
}
