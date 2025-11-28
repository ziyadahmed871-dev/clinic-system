<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Appointment Model
 *
 * Represents an appointment between a doctor and a patient.
 * Appointments are the core of the clinic system workflow.
 *
 * Keep public visibility until authentication changes required
 * TODO: Change visibility to private/protected when moving to production
 */
class Appointment extends Model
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
        'appointment_date',
        'appointment_time',
        'reason',
        'status', // pending, completed, cancelled
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'appointment_date' => 'datetime',
        ];
    }

    /**
     * Relationship: Appointment belongs to a Doctor
     * Each appointment is associated with one doctor
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    /**
     * Relationship: Appointment belongs to a Patient
     * Each appointment is associated with one patient
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    /**
     * Relationship: Appointment has many prescriptions
     * Multiple prescriptions can be created for a single appointment
     */
    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'appointment_id');
    }

    /**
     * Relationship: Appointment has many messages
     * Doctors and patients can communicate about this appointment
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'appointment_id');
    }

    /**
     * Relationship: Appointment has many scan submissions
     * Patient may submit scans related to this appointment
     */
    public function scanSubmissions(): HasMany
    {
        return $this->hasMany(ScanSubmission::class, 'appointment_id');
    }
}

