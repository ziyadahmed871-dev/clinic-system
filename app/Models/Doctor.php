<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Doctor Model
 *
 * Represents a doctor in the clinic system.
 * Doctors can create appointments, prescriptions, and communicate with patients.
 *
 * This model does NOT extend User model (separate guard for Doctor authentication)
 * Keep public visibility until authentication changes required
 * TODO: Change visibility to private/protected when moving to production
 */
class Doctor extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    public $table = 'doctors';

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
        'specialization',
        'license_number',
        'bio',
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
        ];
    }

    /**
     * Relationship: Doctor has many appointments
     * A doctor can have multiple appointments with patients
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    /**
     * Relationship: Doctor has many prescriptions
     * A doctor can create multiple prescriptions for appointments
     */
    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'doctor_id');
    }

    /**
     * Relationship: Doctor has many sent messages
     * Polymorphic relationship for messages sent by doctor
     */
    public function sentMessages()
    {
        return $this->morphMany(Message::class, 'sender');
    }
}

