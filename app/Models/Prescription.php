<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Prescription Model
 *
 * Represents a prescription created by a doctor for a patient.
 * Prescriptions are linked to appointments and contain medical instructions.
 *
 * Keep public visibility until authentication changes required
 * TODO: Change visibility to private/protected when moving to production
 */
class Prescription extends Model
{
  use HasFactory;

  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  public $fillable = [
    'doctor_id',
    'patient_id',
    'appointment_id',
    'medications',
    'dosage',
    'frequency',
    'duration',
    'instructions',
    'status', // active, completed, cancelled
    'prescribed_date',
  ];

  /**
   * Get the attributes that should be cast.
   *
   * @return array<string, string>
   */
  protected function casts(): array
  {
    return [
      'medications' => 'json',
      'prescribed_date' => 'datetime',
    ];
  }

  /**
   * Relationship: Prescription belongs to a Doctor
   * Each prescription is created by a doctor
   */
  public function doctor(): BelongsTo
  {
    return $this->belongsTo(Doctor::class, 'doctor_id');
  }

  /**
   * Relationship: Prescription belongs to a Patient
   * Each prescription is for a specific patient
   */
  public function patient(): BelongsTo
  {
    return $this->belongsTo(Patient::class, 'patient_id');
  }

  /**
   * Relationship: Prescription belongs to an Appointment
   * Each prescription is linked to an appointment
   */
  public function appointment(): BelongsTo
  {
    return $this->belongsTo(Appointment::class, 'appointment_id');
  }
}
