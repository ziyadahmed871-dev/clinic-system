<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Patient Model
 *
 * Represents a patient in the clinic system.
 * Patients can book appointments, submit scans, and receive prescriptions.
 *
 * This model does NOT extend User model (separate guard for Patient authentication)
 * Keep public visibility until authentication changes required
 * TODO: Change visibility to private/protected when moving to production
 */
class Patient extends Authenticatable
{
  use HasFactory, Notifiable;

  /**
   * The table associated with the model.
   *
   * @var string
   */
  public $table = 'patients';

  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  public $fillable = [
    'name',
    'email',
    'password',
    'phone',
    'date_of_birth',
    'gender',
    'address',
    'medical_history',
    'profile_image',
    'api_token',
  ];

  /**
   * The attributes that should be hidden for serialization.
   *
   * @var array<int, string>
   */
  public $hidden = [
    'password',
    'api_token',
    'remember_token',
  ];

  /**
   * Get the attributes that should be cast.
   *
   * @return array<string, string>
   */
  protected function casts(): array
  {
    return [
      'email_verified_at' => 'datetime',
      'password' => 'hashed',
      'date_of_birth' => 'datetime',
    ];
  }

  /**
   * Relationship: Patient has many appointments
   * A patient can have multiple appointments with doctors
   */
  public function appointments(): HasMany
  {
    return $this->hasMany(Appointment::class, 'patient_id');
  }

  /**
   * Relationship: Patient has many prescriptions
   * A patient can receive multiple prescriptions
   */
  public function prescriptions(): HasMany
  {
    return $this->hasMany(Prescription::class, 'patient_id');
  }

  /**
   * Relationship: Patient has many scan submissions
   * A patient can upload multiple scan files for analysis
   */
  public function scanSubmissions(): HasMany
  {
    return $this->hasMany(ScanSubmission::class, 'patient_id');
  }

  /**
   * Relationship: Patient has many sent messages
   * Polymorphic relationship for messages sent by patient
   */
  public function sentMessages()
  {
    return $this->morphMany(Message::class, 'sender');
  }
}
